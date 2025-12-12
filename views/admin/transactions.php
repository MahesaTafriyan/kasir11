<?php
session_start();
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../../controllers/AuthController.php';
require_once __DIR__ . '/../../controllers/TransactionController.php';

$authController = new AuthController();

if (!$authController->isLoggedIn()) {
    header('Location: ../../login.php');
    exit;
}

$transactionController = new TransactionController();

$dateFilter = isset($_GET['date']) ? $_GET['date'] : null;
$transactions = $transactionController->getAll($dateFilter);
$csrfToken = AuthController::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Kasir Gabin</title>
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
                    <a href="products.php" class="nav-link">Produk</a>
                    <a href="transactions.php" class="nav-link active">Transaksi</a>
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
                <h1 class="page-title">Daftar Transaksi</h1>
                <form class="filter-form" method="GET">
                    <input type="date" name="date" value="<?php echo $dateFilter ?? ''; ?>" 
                           onchange="this.form.submit()">
                    <?php if ($dateFilter): ?>
                        <a href="transactions.php" class="btn btn-secondary">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transactions)): ?>
                            <tr><td colspan="7" class="no-data">Tidak ada transaksi</td></tr>
                        <?php else: ?>
                            <?php foreach ($transactions as $trx): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($trx['id_transaksi']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($trx['tanggal'])); ?></td>
                                <td><?php echo htmlspecialchars($trx['nama_pembeli']); ?></td>
                                <td>Rp <?php echo number_format($trx['total'], 0, ',', '.'); ?></td>
                                <td><?php echo ucfirst($trx['metode_bayar']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $trx['status']; ?>">
                                        <?php echo ucfirst($trx['status']); ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <button class="btn btn-small btn-secondary" 
                                            onclick="viewDetails('<?php echo $trx['id_transaksi']; ?>')">Detail</button>
                                    <?php if ($trx['status'] === 'completed'): ?>
                                    <button class="btn btn-small btn-danger" 
                                            onclick="cancelTransaction('<?php echo $trx['id_transaksi']; ?>')">Batal</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Transaksi</h2>
                <button class="btn-close" onclick="closeDetailModal()">×</button>
            </div>
            <div id="detailContent">Loading...</div>
        </div>
    </div>

    <script src="../../assets/js/app.js"></script>
    <script>
        async function viewDetails(idTransaksi) {
            const modal = document.getElementById('detailModal');
            const content = document.getElementById('detailContent');
            
            modal.classList.add('active');
            content.innerHTML = '<p>Loading...</p>';
            
            try {
                const response = await fetch(`../../api/transactions.php?id=${idTransaksi}`);
                const result = await response.json();
                
                if (result.success) {
                    let html = `
                        <div class="transaction-detail">
                            <p><strong>ID:</strong> ${result.transaction.id_transaksi}</p>
                            <p><strong>Tanggal:</strong> ${new Date(result.transaction.tanggal).toLocaleString('id-ID')}</p>
                            <p><strong>Pembeli:</strong> ${result.transaction.nama_pembeli}</p>
                            <p><strong>Metode:</strong> ${result.transaction.metode_bayar}</p>
                            <p><strong>Status:</strong> ${result.transaction.status}</p>
                            <hr>
                            <h3>Items:</h3>
                            <table class="detail-table">
                                <tr><th>Produk</th><th>Qty</th><th>Subtotal</th></tr>
                    `;
                    
                    result.details.forEach(item => {
                        html += `<tr>
                            <td>${item.nama} (${item.rasa})</td>
                            <td>${item.jumlah}</td>
                            <td>Rp ${parseInt(item.subtotal).toLocaleString('id-ID')}</td>
                        </tr>`;
                    });
                    
                    html += `</table>
                            <hr>
                            <p class="total"><strong>Total: Rp ${parseInt(result.transaction.total).toLocaleString('id-ID')}</strong></p>
                        </div>`;
                    
                    content.innerHTML = html;
                } else {
                    content.innerHTML = '<p>Error loading details</p>';
                }
            } catch (error) {
                content.innerHTML = '<p>Error loading details</p>';
            }
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.remove('active');
        }

        async function cancelTransaction(idTransaksi) {
            if (!confirm('Yakin ingin membatalkan transaksi ini? Stok akan dikembalikan.')) return;
            
            try {
                const response = await fetch('../../api/transactions.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        id_transaksi: idTransaksi, 
                        csrf_token: '<?php echo $csrfToken; ?>' 
                    })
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
    </script>
</body>
</html>
