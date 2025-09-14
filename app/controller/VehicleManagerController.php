<?php
namespace App\Controller;

use App\Model\Vehicle;
use Exception;

Class VehicleManagerController extends VehicleBaseController implements VehicleActionsController {
    use FileHandlerController;

    private $lastError = '';

    public function createVehicle(array $data): bool {
        try {
            $vehicle = new Vehicle();
            $vehicle->setName($data['name'] ?? '');
            $vehicle->setType($data['type'] ?? '');
            $vehicle->setPrice($data['price'] ?? 0);
            $vehicle->setImage($data['image'] ?? '');

            if (!$vehicle->isValid()) {
                $this->lastError = implode(', ', $vehicle->getValidationErrors());
                return false;
            }

            $vehicles = $this->readFile();
            $vehicle->setId($this->generateNextId($vehicles));
            $vehicles[] = $vehicle->toArray();
            $this->writeFile($vehicles);
            return true;
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    public function updateVehicle(int $id, array $data): bool {
        try {
            $vehicles = $this->readFile();
            foreach ($vehicles as &$vehicleData) {
                if ($vehicleData['id'] === $id) {
                    $vehicle = Vehicle::fromArray($vehicleData);
                    
                    if (isset($data['name'])) $vehicle->setName($data['name']);
                    if (isset($data['type'])) $vehicle->setType($data['type']);
                    if (isset($data['price'])) $vehicle->setPrice($data['price']);
                    if (isset($data['image'])) $vehicle->setImage($data['image']);

                    if (!$vehicle->isValid()) {
                        $this->lastError = implode(', ', $vehicle->getValidationErrors());
                        return false;
                    }

                    $vehicleData = $vehicle->toArray();
                    $this->writeFile($vehicles);
                    return true;
                }
            }
            $this->lastError = "Vehicle with ID $id not found";
            return false;
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    public function deleteVehicle(int $id): bool {
        try {
            $vehicles = $this->readFile();
            foreach ($vehicles as $index => $vehicle) {
                if ($vehicle['id'] === $id) {
                    array_splice($vehicles, $index, 1);
                    $this->writeFile($vehicles);
                    return true;
                }
            }
            $this->lastError = "Vehicle with ID $id not found";
            return false;
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    public function getVehicle(int $id): ?Vehicle {
        $vehicles = $this->readFile();
        foreach ($vehicles as $vehicleData) {
            if ($vehicleData['id'] === $id) {
                return Vehicle::fromArray($vehicleData);
            }
        }
        return null;
    }

    public function listVehicles(): array {
        $vehiclesData = $this->readFile();
        $vehicles = [];
        foreach ($vehiclesData as $vehicleData) {
            $vehicles[] = Vehicle::fromArray($vehicleData);
        }
        return $vehicles;
    }

    public function getLastError(): string {
        return $this->lastError;
    }

    private function generateNextId(array $vehicles): int {
        if (empty($vehicles)) {
            return 1;
        }
        $maxId = 0;
        foreach ($vehicles as $vehicle) {
            if (isset($vehicle['id']) && $vehicle['id'] > $maxId) {
                $maxId = $vehicle['id'];
            }
        }
        return $maxId + 1;
    }

    public function getDetails(): array {
        return [
            'name' => $this->vehicleName,
            'type' => $this->vehicleType,
            'price' => $this->vehiclePrice,
            'image' => $this->vehicleImage
        ];
    }
}