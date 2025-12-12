-- Database Schema for Kasir Gabin
-- PostgreSQL Version

-- Create products table
CREATE TABLE IF NOT EXISTS produk (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    rasa VARCHAR(50) NOT NULL,
    harga INTEGER NOT NULL DEFAULT 2000,
    stok INTEGER NOT NULL DEFAULT 100,
    gambar VARCHAR(255) DEFAULT ''
);

-- Create transactions table
CREATE TABLE IF NOT EXISTS transaksi (
    id SERIAL PRIMARY KEY,
    id_transaksi VARCHAR(50) UNIQUE NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    nama_pembeli VARCHAR(100) NOT NULL,
    total INTEGER NOT NULL,
    metode_bayar VARCHAR(50) NOT NULL,
    status VARCHAR(20) DEFAULT 'completed'
);

-- Create transaction details table
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id SERIAL PRIMARY KEY,
    id_transaksi VARCHAR(50) NOT NULL,
    id_produk INTEGER NOT NULL,
    jumlah INTEGER NOT NULL,
    subtotal INTEGER NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id) ON DELETE CASCADE
);

-- Create admin table
CREATE TABLE IF NOT EXISTS admin (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert default admin (password: admin123)
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON CONFLICT (username) DO NOTHING;

-- Insert initial products
INSERT INTO produk (nama, rasa, harga, stok, gambar) VALUES 
('Gabin Cokelat', 'Chocolate', 2000, 100, 'chocolate.png'),
('Gabin Original', 'Original', 2000, 100, 'original.png'),
('Gabin Pandan', 'Pandan', 2000, 100, 'pandan.png'),
('Gabin Tape', 'Fermented Cassava', 2000, 100, 'tape.png'),
('Gabin Ubi Ungu', 'Purple Yam', 2000, 100, 'purple_yam.png')
ON CONFLICT DO NOTHING;
