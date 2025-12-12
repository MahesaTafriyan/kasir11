<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/TransactionController.php';

$authController = new AuthController();
$transactionController = new TransactionController();

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $id = $_GET['id'] ?? null;
            
            if ($id) {
                $transaction = $transactionController->getById($id);
                $details = $transactionController->getDetails($id);
                echo json_encode([
                    'success' => true, 
                    'transaction' => $transaction,
                    'details' => $details
                ]);
            } else {
                $date = $_GET['date'] ?? null;
                $transactions = $transactionController->getAll($date);
                echo json_encode(['success' => true, 'transactions' => $transactions]);
            }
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
            
            $result = $transactionController->cancel($data['id_transaksi']);
            echo json_encode([
                'success' => $result, 
                'message' => $result ? 'Transaction cancelled' : 'Failed to cancel'
            ]);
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
