<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/ProductController.php';

$authController = new AuthController();
$productController = new ProductController();

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $search = $_GET['search'] ?? '';
            $flavor = $_GET['flavor'] ?? '';
            $id = $_GET['id'] ?? null;
            
            if ($id) {
                $product = $productController->getById($id);
                echo json_encode(['success' => true, 'product' => $product]);
            } else {
                $products = $productController->getAll($search, $flavor);
                echo json_encode(['success' => true, 'products' => $products]);
            }
            break;
            
        case 'POST':
            if (!$authController->isLoggedIn()) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!AuthController::validateCSRFToken($data['csrf_token'] ?? '')) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
                exit;
            }
            
            $result = $productController->create($data);
            echo json_encode(['success' => $result, 'message' => $result ? 'Product created' : 'Failed to create']);
            break;
            
        case 'PUT':
            if (!$authController->isLoggedIn()) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!AuthController::validateCSRFToken($data['csrf_token'] ?? '')) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
                exit;
            }
            
            $result = $productController->update($data['id'], $data);
            echo json_encode(['success' => $result, 'message' => $result ? 'Product updated' : 'Failed to update']);
            break;
            
        case 'DELETE':
            if (!$authController->isLoggedIn()) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!AuthController::validateCSRFToken($data['csrf_token'] ?? '')) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
                exit;
            }
            
            $result = $productController->delete($data['id']);
            echo json_encode(['success' => $result, 'message' => $result ? 'Product deleted' : 'Failed to delete']);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
