<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/TransactionController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!AuthController::validateCSRFToken($data['csrf_token'] ?? '')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
        exit;
    }
    
    if (empty($data['nama_pembeli']) || empty($data['metode_bayar']) || empty($data['items'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }
    
    $transactionController = new TransactionController();
    $result = $transactionController->create(
        $data['nama_pembeli'],
        $data['metode_bayar'],
        $data['items']
    );
    
    if ($result) {
        echo json_encode([
            'success' => true, 
            'message' => 'Transaction completed',
            'id_transaksi' => $result
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Failed to process transaction. Please check stock availability.']);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
