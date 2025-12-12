<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private $db;
    private $product;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->product = new Product($this->db);
    }

    public function getAll($search = '', $flavor = '') {
        return $this->product->getAll($search, $flavor);
    }

    public function getById($id) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        return $this->product->getById($id);
    }

    public function create($data) {
        $this->product->nama = $data['nama'];
        $this->product->rasa = $data['rasa'];
        $this->product->harga = $data['harga'];
        $this->product->stok = $data['stok'];
        $this->product->gambar = $data['gambar'] ?? '';
        
        return $this->product->create();
    }

    public function update($id, $data) {
        $this->product->id = filter_var($id, FILTER_VALIDATE_INT);
        $this->product->nama = $data['nama'];
        $this->product->rasa = $data['rasa'];
        $this->product->harga = $data['harga'];
        $this->product->stok = $data['stok'];
        $this->product->gambar = $data['gambar'] ?? '';
        
        return $this->product->update();
    }

    public function delete($id) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        return $this->product->delete($id);
    }

    public function getLowStock() {
        return $this->product->getLowStock();
    }

    public function getFlavors() {
        return $this->product->getFlavors();
    }
}
