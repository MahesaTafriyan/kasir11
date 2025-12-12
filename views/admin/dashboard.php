<?php
session_start();
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/TransactionController.php';
require_once __DIR__ . '/../../controllers/ProductController.php';

$authController = new AuthController();

if (!$authController->isLoggedIn()) {
    header('Location: ../../login.php');
    exit;
}

$transactionController = new TransactionController();
$productController = new ProductController();

$stats = $transactionController->getTodayStats();
$bestSellers = $transactionController->getBestSellers();
$lowStock = $productController->getLowStock();
$recentTransactions = $transactionController->getAll();
$recentTransactions = array_slice($recentTransactions, 0, 5);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kasir Gabin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="admin-page">
    <nav class="admin-nav">
        <div class="container">
            <div class="nav-content">
                <a href="dashboard.php" class="nav-logo">Kasir Gabin Admin</a>
                <div class="nav-menu">
                    <a href="dashboard.php" class="nav-link active">Dashboard</a>
                    <a href="products.php" class="nav-link">Produk</a>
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
            <h1 class="page-title">Dashboard</h1>
            
            <div class="stats-grid">
                <div class="stat-card revenue">
                    <div class="stat-icon">💰</div>
                    <div class="stat-content">
                        <h3>Pendapatan Hari Ini</h3>
                        <p class="stat-value">Rp <?php echo number_format($stats['revenue'], 0, ',', '.'); ?></p>
                    </div>
                </div>
                
                <div class="stat-card transactions">
                    <div class="stat-icon">📦</div>
                    <div class="stat-content">
                        <h3>Transaksi Hari Ini</h3>
                        <p class="stat-value"><?php echo $stats['count']; ?></p>
                    </div>
                </div>
                
                <div class="stat-card low-stock-count">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-content">
                        <h3>Stok Menipis</h3>
                        <p class="stat-value"><?php echo count($lowStock); ?> Produk</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h2>Produk Terlaris</h2>
                    <div class="best-sellers-list">
                        <?php if (empty($bestSellers)): ?>
                            <p class="no-data">Belum ada data penjualan</p>
                        <?php else: ?>
                            <?php foreach ($bestSellers as $index => $item): ?>
                            <div class="best-seller-item">
                                <span class="rank">#<?php echo $index + 1; ?></span>
                                <span class="name"><?php echo htmlspecialchars($item['nama']); ?></span>
                                <span class="sold"><?php echo $item['total_sold']; ?> terjual</span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h2>Stok Menipis</h2>
                    <div class="low-stock-list">
                        <?php if (empty($lowStock)): ?>
                            <p class="no-data">Semua stok aman</p>
                        <?php else: ?>
                            <?php foreach ($lowStock as $item): ?>
                            <div class="low-stock-item">
                                <span class="name"><?php echo htmlspecialchars($item['nama']); ?></span>
                                <span class="stock warning"><?php echo $item['stok']; ?> tersisa</span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="dashboard-card full-width">
                <div class="card-header">
                    <h2>Transaksi Terbaru</h2>
                    <a href="transactions.php" class="btn btn-secondary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Tanggal</th>
                                <th>Pembeli</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentTransactions)): ?>
                                <tr><td colspan="5" class="no-data">Belum ada transaksi</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentTransactions as $trx): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($trx['id_transaksi']); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($trx['tanggal'])); ?></td>
                                    <td><?php echo htmlspecialchars($trx['nama_pembeli']); ?></td>
                                    <td>Rp <?php echo number_format($trx['total'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $trx['status']; ?>">
                                            <?php echo ucfirst($trx['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="../../assets/js/app.js"></script>
</body>
</html>
