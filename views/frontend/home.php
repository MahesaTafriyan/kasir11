<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Gabin - Snack Lezat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo">Kasir Gabin</h1>
                <div class="header-actions">
                    <button class="btn-cart" onclick="toggleCart()">
                        <span class="cart-icon">🛒</span>
                        <span class="cart-count" id="cartCount">0</span>
                    </button>
                    <a href="login.php" class="btn-admin">Admin</a>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <section class="search-section">
                <form class="search-form" method="GET" action="">
                    <div class="search-input-group">
                        <input type="text" name="search" placeholder="Cari produk..." 
                               value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                        <button type="submit" class="btn-search">🔍</button>
                    </div>
                    <select name="flavor" class="filter-select" onchange="this.form.submit()">
                        <option value="">Semua Rasa</option>
                        <?php foreach ($flavors as $f): ?>
                            <option value="<?php echo htmlspecialchars($f); ?>" 
                                    <?php echo $flavor === $f ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($f); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </section>

            <?php if (!empty($lowStock)): ?>
            <div class="alert alert-warning">
                <strong>Stok Menipis!</strong> 
                <?php foreach ($lowStock as $item): ?>
                    <?php echo htmlspecialchars($item['nama']); ?> (<?php echo $item['stok']; ?>), 
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <section class="products-section">
                <h2 class="section-title">Menu Gabin</h2>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card" data-id="<?php echo $product['id']; ?>">
                        <div class="product-image" style="background-color: <?php echo getFlavorColor($product['rasa']); ?>">
                            <span class="flavor-icon"><?php echo getFlavorEmoji($product['rasa']); ?></span>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['nama']); ?></h3>
                            <p class="product-flavor"><?php echo htmlspecialchars($product['rasa']); ?></p>
                            <p class="product-price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></p>
                            <p class="product-stock <?php echo $product['stok'] < 10 ? 'low-stock' : ''; ?>">
                                Stok: <?php echo $product['stok']; ?>
                            </p>
                        </div>
                        <button class="btn btn-add-cart" 
                                onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['nama']); ?>', <?php echo $product['harga']; ?>, <?php echo $product['stok']; ?>)"
                                <?php echo $product['stok'] <= 0 ? 'disabled' : ''; ?>>
                            <?php echo $product['stok'] <= 0 ? 'Habis' : 'Tambah'; ?>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>

    <aside class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h2>Keranjang Belanja</h2>
            <button class="btn-close" onclick="toggleCart()">×</button>
        </div>
        <div class="cart-items" id="cartItems">
            <p class="cart-empty">Keranjang kosong</p>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">Rp 0</span>
            </div>
            <button class="btn btn-primary btn-block" onclick="goToCheckout()" id="checkoutBtn" disabled>
                Checkout
            </button>
        </div>
    </aside>
    <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>

    <script src="assets/js/app.js"></script>
</body>
</html>

<?php
function getFlavorColor($flavor) {
    $colors = [
        'Chocolate' => '#8B4513',
        'Original' => '#F5DEB3',
        'Pandan' => '#228B22',
        'Fermented Cassava' => '#DAA520',
        'Purple Yam' => '#9370DB'
    ];
    return $colors[$flavor] ?? '#A0522D';
}

function getFlavorEmoji($flavor) {
    $emojis = [
        'Chocolate' => '🍫',
        'Original' => '🥐',
        'Pandan' => '🌿',
        'Fermented Cassava' => '🍠',
        'Purple Yam' => '🍇'
    ];
    return $emojis[$flavor] ?? '🥧';
}
?>
