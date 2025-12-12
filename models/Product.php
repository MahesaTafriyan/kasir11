<?php
class Product {
    private $conn;
    private $table = 'produk';

    public $id;
    public $nama;
    public $rasa;
    public $harga;
    public $stok;
    public $gambar;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($search = '', $flavor = '') {
        $query = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $query .= " AND (nama ILIKE :search OR rasa ILIKE :search)";
            $params[':search'] = "%{$search}%";
        }
        
        if (!empty($flavor)) {
            $query .= " AND rasa = :flavor";
            $params[':flavor'] = $flavor;
        }
        
        $query .= " ORDER BY id ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create() {
        $query = "INSERT INTO {$this->table} (nama, rasa, harga, stok, gambar) VALUES (:nama, :rasa, :harga, :stok, :gambar)";
        $stmt = $this->conn->prepare($query);
        
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->rasa = htmlspecialchars(strip_tags($this->rasa));
        $this->harga = filter_var($this->harga, FILTER_VALIDATE_INT);
        $this->stok = filter_var($this->stok, FILTER_VALIDATE_INT);
        $this->gambar = htmlspecialchars(strip_tags($this->gambar));
        
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':rasa', $this->rasa);
        $stmt->bindParam(':harga', $this->harga);
        $stmt->bindParam(':stok', $this->stok);
        $stmt->bindParam(':gambar', $this->gambar);
        
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE {$this->table} SET nama = :nama, rasa = :rasa, harga = :harga, stok = :stok, gambar = :gambar WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->rasa = htmlspecialchars(strip_tags($this->rasa));
        $this->harga = filter_var($this->harga, FILTER_VALIDATE_INT);
        $this->stok = filter_var($this->stok, FILTER_VALIDATE_INT);
        $this->gambar = htmlspecialchars(strip_tags($this->gambar));
        
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':rasa', $this->rasa);
        $stmt->bindParam(':harga', $this->harga);
        $stmt->bindParam(':stok', $this->stok);
        $stmt->bindParam(':gambar', $this->gambar);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function updateStock($id, $quantity) {
        $query = "UPDATE {$this->table} SET stok = stok - :quantity WHERE id = :id AND stok >= :quantity";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getLowStock($threshold = 10) {
        $query = "SELECT * FROM {$this->table} WHERE stok < :threshold ORDER BY stok ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':threshold', $threshold);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFlavors() {
        $query = "SELECT DISTINCT rasa FROM {$this->table} ORDER BY rasa";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
