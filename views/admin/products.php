<?php
session_start();
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

$authController = new AuthController();

if (!$authController->isLoggedIn()) {
    header('Location: ../../login.php');
    exit;
}

$productController = new ProductController();
$products = $productController->getAll();
$csrfToken = AuthController::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Kasir Gabin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="admin-page">
    <nav class="admin-nav">
        <div class="container">
            <div class="nav-content">
                <a href="dashboard.php" class="nav-logo">Kasir Gabin Admin</a>
                <div class="nav-menu">
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                    <a href="products.php" class="nav-link active">Produk</a>
                    <a href="transactions.php" class="nav-link">Transaksi</a>
                    <a href="../../index.php" class="nav-link">Toko</a>
                    <a href="../../api/logout.php" class="nav-link logout">Logout</a>
                </div>
                <button class="mobile-menu-btn" onclick="toggleMobileMenu()">☰</button>
            </div>
        </div>
    </nav>

    <main class="admin-main">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Kelola Produk</h1>
                <button class="btn btn-primary" onclick="openProductModal()">+ Tambah Produk</button>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Rasa</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr data-id="<?php echo $product['id']; ?>">
                            <td><?php echo $product['id']; ?></td>
                            <td><?php echo htmlspecialchars($product['nama']); ?></td>
                            <td><?php echo htmlspecialchars($product['rasa']); ?></td>
                            <td>Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                            <td class="<?php echo $product['stok'] < 10 ? 'low-stock' : ''; ?>">
                                <?php echo $product['stok']; ?>
                            </td>
                            <td class="actions">
                                <button class="btn btn-small btn-secondary" 
                                        onclick='editProduct(<?php echo json_encode($product); ?>)'>Edit</button>
                                <button class="btn btn-small btn-danger" 
                                        onclick="deleteProduct(<?php echo $product['id']; ?>)">Hapus</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div class="modal" id="productModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Produk</h2>
                <button class="btn-close" onclick="closeProductModal()">×</button>
            </div>
            <form id="productForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="id" id="productId">
                
                <div class="form-group">
                    <label for="nama">Nama Produk *</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                
                <div class="form-group">
                    <label for="rasa">Rasa *</label>
                    <select id="rasa" name="rasa" required>
                        <option value="Chocolate">Chocolate</option>
                        <option value="Original">Original</option>
                        <option value="Pandan">Pandan</option>
                        <option value="Fermented Cassava">Fermented Cassava</option>
                        <option value="Purple Yam">Purple Yam</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="harga">Harga (Rp) *</label>
                    <input type="number" id="harga" name="harga" required min="0" value="2000">
                </div>
                
                <div class="form-group">
                    <label for="stok">Stok *</label>
                    <input type="number" id="stok" name="stok" required min="0" value="100">
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeProductModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../../assets/js/app.js"></script>
    <script>
        function openProductModal(product = null) {
            const modal = document.getElementById('productModal');
            const title = document.getElementById('modalTitle');
            const form = document.getElementById('productForm');
            
            form.reset();
            document.getElementById('productId').value = '';
            document.getElementById('harga').value = 2000;
            document.getElementById('stok').value = 100;
            
            if (product) {
                title.textContent = 'Edit Produk';
                document.getElementById('productId').value = product.id;
                document.getElementById('nama').value = product.nama;
                document.getElementById('rasa').value = product.rasa;
                document.getElementById('harga').value = product.harga;
                document.getElementById('stok').value = product.stok;
            } else {
                title.textContent = 'Tambah Produk';
            }
            
            modal.classList.add('active');
        }

        function closeProductModal() {
            document.getElementById('productModal').classList.remove('active');
        }

        function editProduct(product) {
            openProductModal(product);
        }

        async function deleteProduct(id) {
            if (!confirm('Yakin ingin menghapus produk ini?')) return;
            
            try {
                const response = await fetch('../../api/products.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, csrf_token: '<?php echo $csrfToken; ?>' })
                });
                
                const result = await response.json();
                if (result.success) {
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan');
            }
        }

        document.getElementById('productForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            const isEdit = data.id !== '';
            
            try {
                const response = await fetch('../../api/products.php', {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                if (result.success) {
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan');
            }
        });
    </script>
</body>
</html>
