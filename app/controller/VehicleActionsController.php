<?php
namespace App\Controller;

interface VehicleActionsController {
    public function createVehicle(array $data): bool;
    public function updateVehicle(int $id, array $data): bool;
    public function deleteVehicle(int $id): bool;
    public function listVehicles(): array;
    
}