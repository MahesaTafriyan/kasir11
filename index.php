<?php
session_start();
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/AuthController.php';

$productController = new ProductController();

$search = isset($_GET['search']) ? $_GET['search'] : '';
$flavor = isset($_GET['flavor']) ? $_GET['flavor'] : '';

$products = $productController->getAll($search, $flavor);
$flavors = $productController->getFlavors();
$lowStock = $productController->getLowStock();

$csrfToken = AuthController::generateCSRFToken();

include __DIR__ . '/views/frontend/home.php';
