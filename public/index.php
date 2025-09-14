<?php
$autoload = __DIR__ . "/../vendor/autoload.php";
if (!file_exists($autoload)) {
    die("Please run 'composer install' to set up the project dependencies.");
}
require_once $autoload;

define ("VIEW_PATH", __DIR__ . "/views/");

use App\Controller\Router;

// Initialize router and handle request
$router = new Router();
$result = $router->handleRequest();

// Extract variables for the view
$action = $result['action'] ?? 'index';
$vehicles = $result['vehicles'] ?? [];
$vehicle = $result['vehicle'] ?? null;
$error = $result['error'] ?? '';
$data = $result['data'] ?? [];
$successMessage = $router->getSuccessMessage();
$errorMessage = $router->getErrorMessage();

// Handle different actions
switch ($action) {
    case 'create':
        include VIEW_PATH . 'create.php';
        break;
    case 'update':
        include VIEW_PATH . 'update.php';
        break;
    case 'delete':
        include VIEW_PATH . 'delete.php';
        break;
    case 'view':
        include VIEW_PATH . 'view.php';
        break;
    case 'api_get_vehicle':
        // This will be handled by the router and exit
        break;
    default: // index
        include VIEW_PATH . 'index_content.php';
        break;
}
?>
