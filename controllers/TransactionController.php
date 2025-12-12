<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Transaction.php';

class TransactionController {
    private $db;
    private $transaction;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->transaction = new Transaction($this->db);
    }

    public function create($buyerName, $paymentMethod, $items) {
        if (empty($buyerName) || strlen(trim($buyerName)) < 2) {
            throw new Exception("Invalid buyer name");
        }
        
        $allowedPaymentMethods = ['cash', 'transfer', 'qris'];
        if (!in_array(strtolower($paymentMethod), $allowedPaymentMethods)) {
            throw new Exception("Invalid payment method");
        }
        
        if (empty($items) || !is_array($items)) {
            throw new Exception("No items in cart");
        }
        
        $this->transaction->nama_pembeli = $buyerName;
        $this->transaction->metode_bayar = $paymentMethod;
        
        return $this->transaction->create($items);
    }

    public function getAll($date = null) {
        return $this->transaction->getAll($date);
    }

    public function getById($id_transaksi) {
        $id_transaksi = htmlspecialchars(strip_tags($id_transaksi));
        return $this->transaction->getById($id_transaksi);
    }

    public function getDetails($id_transaksi) {
        $id_transaksi = htmlspecialchars(strip_tags($id_transaksi));
        return $this->transaction->getDetails($id_transaksi);
    }

    public function cancel($id_transaksi) {
        $id_transaksi = htmlspecialchars(strip_tags($id_transaksi));
        return $this->transaction->cancel($id_transaksi);
    }

    public function getTodayStats() {
        return $this->transaction->getTodayStats();
    }

    public function getBestSellers() {
        return $this->transaction->getBestSellers();
    }
}
