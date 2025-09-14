<?php
namespace App\Controller;

abstract class VehicleBaseController {
    protected $vehicleName;
    protected $vehicleType;
    protected $vehiclePrice;
    protected $vehicleImage;

    public function __construct($name, $type, $price, $image) {
        $this->vehicleName = $name;
        $this->vehicleType = $type;
        $this->vehiclePrice = $price;
        $this->vehicleImage = $image;
    }

    abstract public function getDetails(): array;

    public function anotherMethod() {
        return "This is another method in the base controller.";
    }
}