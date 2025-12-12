<?php
session_start();
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../../controllers/AuthController.php';

$csrfToken = AuthController::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Kasir Gabin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="../../index.php" class="logo">Kasir Gabin</a>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="checkout-container">
                <h1 class="page-title">Checkout</h1>
                
                <div class="checkout-grid">
                    <div class="checkout-form-section">
                        <h2>Data Pembeli</h2>
                        <form id="checkoutForm" class="checkout-form">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                            
                            <div class="form-group">
                                <label for="nama_pembeli">Nama Pembeli *</label>
                                <input type="text" id="nama_pembeli" name="nama_pembeli" required 
                                       placeholder="Masukkan nama Anda">
                            </div>
                            
                            <div class="form-group">
                                <label for="metode_bayar">Metode Pembayaran *</label>
                                <select id="metode_bayar" name="metode_bayar" required>
                                    <option value="">Pilih metode pembayaran</option>
                                    <option value="cash">Cash</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="qris">QRIS</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
                                <span class="btn-text">Konfirmasi Pembayaran</span>
                                <span class="btn-loading" style="display: none;">Processing...</span>
                            </button>
                        </form>
                    </div>
                    
                    <div class="checkout-summary-section">
                        <h2>Ringkasan Pesanan</h2>
                        <div class="order-summary" id="orderSummary">
                            <p>Loading...</p>
                        </div>
                        <div class="order-total">
                            <span>Total:</span>
                            <span id="orderTotal">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal" id="successModal">
        <div class="modal-content">
            <div class="modal-icon success">✓</div>
            <h2>Pembayaran Berhasil!</h2>
            <p>Transaksi Anda telah berhasil diproses.</p>
            <p class="transaction-id">ID Transaksi: <span id="transactionId"></span></p>
            <button class="btn btn-primary" onclick="window.location.href='../../index.php'">
                Kembali ke Beranda
            </button>
        </div>
    </div>

    <script src="../../assets/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            renderOrderSummary();
        });

        function renderOrderSummary() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const summaryEl = document.getElementById('orderSummary');
            const totalEl = document.getElementById('orderTotal');
            
            if (cart.length === 0) {
                window.location.href = '../../index.php';
                return;
            }
            
            let html = '';
            let total = 0;
            
            cart.forEach(item => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                html += `
                    <div class="order-item">
                        <span class="item-name">${item.name} × ${item.quantity}</span>
                        <span class="item-price">Rp ${subtotal.toLocaleString('id-ID')}</span>
                    </div>
                `;
            });
            
            summaryEl.innerHTML = html;
            totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        document.getElementById('checkoutForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoading = submitBtn.querySelector('.btn-loading');
            
            submitBtn.disabled = true;
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';
            
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const formData = new FormData(this);
            
            const items = cart.map(item => ({
                id_produk: item.id,
                jumlah: item.quantity,
                subtotal: item.price * item.quantity
            }));
            
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            const data = {
                nama_pembeli: formData.get('nama_pembeli'),
                metode_bayar: formData.get('metode_bayar'),
                items: items,
                total: total,
                csrf_token: formData.get('csrf_token')
            };
            
            try {
                const response = await fetch('../../api/checkout.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    localStorage.removeItem('cart');
                    document.getElementById('transactionId').textContent = result.id_transaksi;
                    document.getElementById('successModal').classList.add('active');
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
                console.error(error);
            } finally {
                submitBtn.disabled = false;
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
            }
        });
    </script>
</body>
</html>
