<?php
namespace App\Model;

class Vehicle {
    private $id;
    private $name;
    private $type;
    private $price;
    private $image;

    public function __construct($id = null, $name = '', $type = '', $price = 0, $image = '') {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->price = $price;
        $this->image = $image;
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getType() {
        return $this->type;
    }

    public function getPrice() {
        return $this->price;
    }

    public function getImage() {
        return $this->image;
    }

    // Setters
    public function setId($id) {
        $this->id = $id;
    }

    public function setName($name) {
        $this->name = trim($name);
    }

    public function setType($type) {
        $this->type = trim($type);
    }

    public function setPrice($price) {
        $this->price = (float)$price;
    }

    public function setImage($image) {
        $this->image = trim($image);
    }

    // Convert to array for JSON storage
    public function toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'price' => $this->price,
            'image' => $this->image
        ];
    }

    // Create from array (for loading from JSON)
    public static function fromArray($data) {
        return new self(
            $data['id'] ?? null,
            $data['name'] ?? '',
            $data['type'] ?? '',
            $data['price'] ?? 0,
            $data['image'] ?? ''
        );
    }

    // Validation methods
    public function isValid() {
        return $this->validateName() && $this->validateType() && $this->validatePrice();
    }

    public function validateName() {
        return !empty($this->name) && strlen($this->name) >= 2;
    }

    public function validateType() {
        return !empty($this->type) && strlen($this->type) >= 2;
    }

    public function validatePrice() {
        return $this->price > 0;
    }

    public function getValidationErrors() {
        $errors = [];
        
        if (!$this->validateName()) {
            $errors[] = 'Vehicle name must be at least 2 characters long';
        }
        
        if (!$this->validateType()) {
            $errors[] = 'Vehicle type must be at least 2 characters long';
        }
        
        if (!$this->validatePrice()) {
            $errors[] = 'Vehicle price must be greater than 0';
        }
        
        return $errors;
    }

    // Format price for display
    public function getFormattedPrice() {
        return '$' . number_format($this->price, 2);
    }
}
