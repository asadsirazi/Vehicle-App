<?php
namespace App\Controller;

use App\Model\Vehicle;

class Router {
    private $vehicleManager;

    public function __construct() {
        // Initialize with dummy values for base controller
        $this->vehicleManager = new VehicleManagerController('', '', 0, '');
    }

    public function handleRequest() {
        $action = $_GET['action'] ?? 'index';
        $id = $_GET['id'] ?? null;

        switch ($action) {
            case 'create':
                return $this->handleCreate();
            case 'update':
                return $this->handleUpdate($id);
            case 'delete':
                return $this->handleDelete($id);
            case 'view':
                return $this->handleView($id);
            case 'api_get_vehicle':
                return $this->handleApiGetVehicle($id);
            case 'index':
            default:
                return $this->handleIndex();
        }
    }

    private function handleIndex() {
        $vehicles = $this->vehicleManager->listVehicles();
        return [
            'action' => 'index',
            'vehicles' => $vehicles,
            'success' => true
        ];
    }

    private function handleCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'type' => $_POST['vtype'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'image' => $_POST['image_url'] ?? ''
            ];

            $success = $this->vehicleManager->createVehicle($data);
            
            if ($success) {
                header('Location: index.php?success=created');
                exit;
            } else {
                return [
                    'action' => 'create',
                    'error' => $this->vehicleManager->getLastError(),
                    'data' => $data
                ];
            }
        }

        return ['action' => 'create'];
    }

    private function handleUpdate($id) {
        if (!$id) {
            header('Location: index.php?error=invalid_id');
            exit;
        }

        $vehicle = $this->vehicleManager->getVehicle((int)$id);
        if (!$vehicle) {
            header('Location: index.php?error=vehicle_not_found');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'type' => $_POST['vtype'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'image' => $_POST['image_url'] ?? ''
            ];

            $success = $this->vehicleManager->updateVehicle((int)$id, $data);
            
            if ($success) {
                header('Location: index.php?success=updated');
                exit;
            } else {
                return [
                    'action' => 'update',
                    'vehicle' => $vehicle,
                    'error' => $this->vehicleManager->getLastError(),
                    'data' => $data
                ];
            }
        }

        return [
            'action' => 'update',
            'vehicle' => $vehicle
        ];
    }

    private function handleDelete($id) {
        if (!$id) {
            header('Location: index.php?error=invalid_id');
            exit;
        }

        $vehicle = $this->vehicleManager->getVehicle((int)$id);
        if (!$vehicle) {
            header('Location: index.php?error=vehicle_not_found');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = $this->vehicleManager->deleteVehicle((int)$id);
            
            if ($success) {
                header('Location: index.php?success=deleted');
                exit;
            } else {
                return [
                    'action' => 'delete',
                    'vehicle' => $vehicle,
                    'error' => $this->vehicleManager->getLastError()
                ];
            }
        }

        return [
            'action' => 'delete',
            'vehicle' => $vehicle
        ];
    }

    private function handleView($id) {
        if (!$id) {
            header('Location: index.php?error=invalid_id');
            exit;
        }

        $vehicle = $this->vehicleManager->getVehicle((int)$id);
        if (!$vehicle) {
            header('Location: index.php?error=vehicle_not_found');
            exit;
        }

        return [
            'action' => 'view',
            'vehicle' => $vehicle
        ];
    }

    private function handleApiGetVehicle($id) {
        header('Content-Type: application/json');
        
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid vehicle ID']);
            exit;
        }

        $vehicle = $this->vehicleManager->getVehicle((int)$id);
        if (!$vehicle) {
            http_response_code(404);
            echo json_encode(['error' => 'Vehicle not found']);
            exit;
        }

        echo json_encode([
            'success' => true,
            'vehicle' => [
                'id' => $vehicle->getId(),
                'name' => $vehicle->getName(),
                'type' => $vehicle->getType(),
                'price' => $vehicle->getPrice(),
                'formattedPrice' => $vehicle->getFormattedPrice(),
                'image' => $vehicle->getImage()
            ]
        ]);
        exit;
    }

    public function getSuccessMessage() {
        $success = $_GET['success'] ?? '';
        switch ($success) {
            case 'created':
                return 'Vehicle added successfully!';
            case 'updated':
                return 'Vehicle updated successfully!';
            case 'deleted':
                return 'Vehicle deleted successfully!';
            default:
                return '';
        }
    }

    public function getErrorMessage() {
        $error = $_GET['error'] ?? '';
        switch ($error) {
            case 'invalid_id':
                return 'Invalid vehicle ID provided.';
            case 'vehicle_not_found':
                return 'Vehicle not found.';
            default:
                return '';
        }
    }
}
