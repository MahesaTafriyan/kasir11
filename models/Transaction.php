<?php
class Transaction {
    private $conn;
    private $table = 'transaksi';
    private $detailTable = 'detail_transaksi';

    public $id_transaksi;
    public $tanggal;
    public $nama_pembeli;
    public $total;
    public $metode_bayar;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($items) {
        try {
            $this->conn->beginTransaction();
            
            $verifiedItems = [];
            $calculatedTotal = 0;
            
            foreach ($items as $item) {
                $productId = filter_var($item['id_produk'], FILTER_VALIDATE_INT);
                $quantity = filter_var($item['jumlah'], FILTER_VALIDATE_INT);
                
                if ($productId === false || $quantity === false || $quantity <= 0) {
                    throw new Exception("Invalid product ID or quantity");
                }
                
                $productQuery = "SELECT id, nama, harga, stok FROM produk WHERE id = :id FOR UPDATE";
                $productStmt = $this->conn->prepare($productQuery);
                $productStmt->bindParam(':id', $productId);
                $productStmt->execute();
                $product = $productStmt->fetch();
                
                if (!$product) {
                    throw new Exception("Product not found: ID {$productId}");
                }
                
                if ($product['stok'] < $quantity) {
                    throw new Exception("Insufficient stock for {$product['nama']}. Available: {$product['stok']}");
                }
                
                $subtotal = $product['harga'] * $quantity;
                $calculatedTotal += $subtotal;
                
                $verifiedItems[] = [
                    'id_produk' => $productId,
                    'jumlah' => $quantity,
                    'subtotal' => $subtotal,
                    'harga' => $product['harga']
                ];
            }
            
            if ($calculatedTotal <= 0) {
                throw new Exception("Invalid total amount");
            }
            
            $this->total = $calculatedTotal;
            $this->id_transaksi = 'TRX' . date('YmdHis') . rand(100, 999);
            $this->tanggal = date('Y-m-d H:i:s');
            $this->status = 'completed';
            
            $query = "INSERT INTO {$this->table} (id_transaksi, tanggal, nama_pembeli, total, metode_bayar, status) 
                      VALUES (:id_transaksi, :tanggal, :nama_pembeli, :total, :metode_bayar, :status)";
            $stmt = $this->conn->prepare($query);
            
            $this->nama_pembeli = htmlspecialchars(strip_tags($this->nama_pembeli));
            $this->metode_bayar = htmlspecialchars(strip_tags($this->metode_bayar));
            
            $stmt->bindParam(':id_transaksi', $this->id_transaksi);
            $stmt->bindParam(':tanggal', $this->tanggal);
            $stmt->bindParam(':nama_pembeli', $this->nama_pembeli);
            $stmt->bindParam(':total', $this->total);
            $stmt->bindParam(':metode_bayar', $this->metode_bayar);
            $stmt->bindParam(':status', $this->status);
            $stmt->execute();
            
            foreach ($verifiedItems as $item) {
                $detailQuery = "INSERT INTO {$this->detailTable} (id_transaksi, id_produk, jumlah, subtotal) 
                               VALUES (:id_transaksi, :id_produk, :jumlah, :subtotal)";
                $detailStmt = $this->conn->prepare($detailQuery);
                $detailStmt->bindParam(':id_transaksi', $this->id_transaksi);
                $detailStmt->bindParam(':id_produk', $item['id_produk']);
                $detailStmt->bindParam(':jumlah', $item['jumlah']);
                $detailStmt->bindParam(':subtotal', $item['subtotal']);
                $detailStmt->execute();
                
                $stockQuery = "UPDATE produk SET stok = stok - :jumlah WHERE id = :id_produk";
                $stockStmt = $this->conn->prepare($stockQuery);
                $stockStmt->bindParam(':jumlah', $item['jumlah']);
                $stockStmt->bindParam(':id_produk', $item['id_produk']);
                $stockStmt->execute();
            }
            
            $this->conn->commit();
            return $this->id_transaksi;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Transaction Error: " . $e->getMessage());
            return false;
        }
    }

    public function getAll($date = null) {
        $query = "SELECT * FROM {$this->table}";
        $params = [];
        
        if ($date) {
            $query .= " WHERE DATE(tanggal) = :date";
            $params[':date'] = $date;
        }
        
        $query .= " ORDER BY tanggal DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById($id_transaksi) {
        $query = "SELECT * FROM {$this->table} WHERE id_transaksi = :id_transaksi";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_transaksi', $id_transaksi);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getDetails($id_transaksi) {
        $query = "SELECT dt.*, p.nama, p.rasa FROM {$this->detailTable} dt 
                  JOIN produk p ON dt.id_produk = p.id 
                  WHERE dt.id_transaksi = :id_transaksi";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_transaksi', $id_transaksi);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function cancel($id_transaksi) {
        try {
            $this->conn->beginTransaction();
            
            $details = $this->getDetails($id_transaksi);
            foreach ($details as $detail) {
                $stockQuery = "UPDATE produk SET stok = stok + :jumlah WHERE id = :id_produk";
                $stockStmt = $this->conn->prepare($stockQuery);
                $stockStmt->bindParam(':jumlah', $detail['jumlah']);
                $stockStmt->bindParam(':id_produk', $detail['id_produk']);
                $stockStmt->execute();
            }
            
            $query = "UPDATE {$this->table} SET status = 'cancelled' WHERE id_transaksi = :id_transaksi";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id_transaksi', $id_transaksi);
            $stmt->execute();
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Cancel Error: " . $e->getMessage());
            return false;
        }
    }

    public function getTodayStats() {
        $today = date('Y-m-d');
        
        $revenueQuery = "SELECT COALESCE(SUM(total), 0) as revenue FROM {$this->table} 
                         WHERE DATE(tanggal) = :today AND status = 'completed'";
        $stmt = $this->conn->prepare($revenueQuery);
        $stmt->bindParam(':today', $today);
        $stmt->execute();
        $revenue = $stmt->fetch()['revenue'];
        
        $countQuery = "SELECT COUNT(*) as count FROM {$this->table} 
                       WHERE DATE(tanggal) = :today AND status = 'completed'";
        $stmt = $this->conn->prepare($countQuery);
        $stmt->bindParam(':today', $today);
        $stmt->execute();
        $count = $stmt->fetch()['count'];
        
        return ['revenue' => $revenue, 'count' => $count];
    }

    public function getBestSellers($limit = 5) {
        $query = "SELECT p.id, p.nama, p.rasa, COALESCE(SUM(dt.jumlah), 0) as total_sold 
                  FROM produk p 
                  LEFT JOIN {$this->detailTable} dt ON p.id = dt.id_produk 
                  LEFT JOIN {$this->table} t ON dt.id_transaksi = t.id_transaksi AND t.status = 'completed'
                  GROUP BY p.id, p.nama, p.rasa 
                  ORDER BY total_sold DESC 
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
