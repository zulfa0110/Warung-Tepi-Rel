<?php
require_once 'config.php';

$pageTitle = 'Kasir';
$page = 'kasir';

$message = '';
$printId = null;

// Process transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_data'])) {
    $cart = json_decode($_POST['cart_data'], true);
    $nama_pelanggan = clean($_POST['nama_pelanggan'] ?? '') ?: 'Pelanggan Umum';
    $bayar = intval($_POST['bayar_value']);

    if (!empty($cart) && $bayar > 0) {
        $total = array_sum(array_column($cart, 'subtotal'));
        $kembalian = $bayar - $total;

        if ($kembalian >= 0) {
            // Generate transaction code
            $kode = 'TRX' . date('YmdHis') . rand(100, 999);

            // Insert transaction
            $userId = $_SESSION['user_id'];
            $sql = "INSERT INTO transaksi (kode_transaksi, total, bayar, kembalian, user_id, nama_pelanggan) 
                    VALUES ('$kode', $total, $bayar, $kembalian, $userId, '$nama_pelanggan')";

            if (mysqli_query($conn, $sql)) {
                $transaksiId = mysqli_insert_id($conn);

                // Insert details
                foreach ($cart as $item) {
                    $menuId = intval($item['id']);
                    $namaMenu = clean($item['nama']);
                    $harga = intval($item['harga']);
                    $qty = intval($item['qty']);
                    $subtotal = intval($item['subtotal']);

                    mysqli_query($conn, "INSERT INTO detail_transaksi (transaksi_id, menu_id, nama_menu, harga, jumlah, subtotal) 
                                        VALUES ($transaksiId, $menuId, '$namaMenu', $harga, $qty, $subtotal)");

                    // Update stock
                    mysqli_query($conn, "UPDATE menu SET stok = stok - $qty WHERE id = $menuId");
                }

                $message = 'Transaksi berhasil!';
                $printId = $transaksiId;
            }
        }
    }
}

// Get categories
$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");

// Get menu items
$menus = mysqli_query($conn, "
    SELECT m.*, k.nama_kategori, k.icon 
    FROM menu m 
    LEFT JOIN kategori k ON m.kategori_id = k.id 
    WHERE m.is_active = 1 
    ORDER BY k.nama_kategori, m.nama_menu
");

include 'includes/header.php';
?>

<div class="app-wrapper">
    <?php if (isAdmin()): ?>
    <?php include 'includes/sidebar_admin.php'; ?>
    <?php else: ?>
    <?php include 'includes/sidebar_kasir.php'; ?>
    <?php endif; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <h1 class="page-title"><i class="bi bi-calculator"></i> Kasir</h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-date">
                    <i class="bi bi-calendar3"></i>
                    <?= date('d M Y') ?>
                </div>
            </div>
        </header>

        <div class="content-wrapper">
            <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> <?= $message ?>
                <?php if ($printId): ?>
                <a href="?p=cetak_struk&id=<?= $printId ?>" target="_blank" class="btn btn-sm btn-primary"
                    style="margin-left: 1rem;">
                    <i class="bi bi-printer"></i> Cetak Struk
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="kasir-wrapper">
                <!-- Menu Section -->
                <div class="menu-section">
                    <!-- Category Tabs -->
                    <div class="category-tabs">
                        <button class="category-tab active" onclick="filterCategory('all')">
                            <i class="bi bi-grid"></i> Semua
                        </button>
                        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <button class="category-tab" onclick="filterCategory(<?= $cat['id'] ?>)">
                            <i class="bi <?= $cat['icon'] ?>"></i> <?= $cat['nama_kategori'] ?>
                        </button>
                        <?php endwhile; ?>
                    </div>

                    <!-- Search -->
                    <div style="padding: 1rem 1.5rem; background: var(--white);">
                        <div class="search-box" style="max-width: 100%;">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari menu..." onkeyup="searchMenu(this.value)">
                        </div>
                    </div>

                    <!-- Menu Grid -->
                    <div class="menu-grid-wrapper">
                        <div class="menu-grid">
                            <?php while ($menu = mysqli_fetch_assoc($menus)): ?>
                            <div class="menu-card" data-id="<?= $menu['id'] ?>"
                                data-kategori="<?= $menu['kategori_id'] ?>"
                                data-nama="<?= strtolower($menu['nama_menu']) ?>"
                                onclick="addToCart(<?= $menu['id'] ?>, '<?= addslashes($menu['nama_menu']) ?>', <?= $menu['harga'] ?>, <?= $menu['stok'] ?>)">
                                <div class="menu-image">
                                    <?php if ($menu['gambar'] && file_exists($menu['gambar'])): ?>
                                    <img src="<?= $menu['gambar'] ?>" alt="<?= $menu['nama_menu'] ?>">
                                    <?php else: ?>
                                    <i class="bi <?= $menu['icon'] ?? 'bi-tag' ?>"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="menu-name"><?= $menu['nama_menu'] ?></div>
                                <div class="menu-price"><?= rupiah($menu['harga']) ?></div>
                                <div class="menu-stock">Stok: <?= $menu['stok'] ?></div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>

                <!-- Cart Section -->
                <div class="cart-section">
                    <div class="cart-header">
                        <h3><i class="bi bi-cart3"></i> Keranjang</h3>
                        <span class="cart-count" id="cart-count">0</span>
                    </div>

                    <div class="cart-items" id="cart-items">
                        <div class="cart-empty">
                            <i class="bi bi-cart-x"></i>
                            <p>Keranjang kosong</p>
                        </div>
                    </div>

                    <div class="cart-footer">
                        <form method="POST" id="transaction-form">
                            <input type="hidden" name="cart_data" id="cart-data">
                            <input type="hidden" name="bayar_value" id="bayar-value">

                            <div class="customer-input">
                                <label>Nama Pelanggan (Opsional)</label>
                                <input type="text" name="nama_pelanggan" placeholder="Kosongkan jika tidak diketahui">
                            </div>

                            <div class="cart-summary">
                                <div class="cart-summary-row total">
                                    <span>Total</span>
                                    <span id="cart-total">Rp 0</span>
                                </div>
                            </div>

                            <div class="quick-cash">
                                <button type="button" class="quick-cash-btn" onclick="setQuickCash(10000)">10rb</button>
                                <button type="button" class="quick-cash-btn" onclick="setQuickCash(20000)">20rb</button>
                                <button type="button" class="quick-cash-btn" onclick="setQuickCash(50000)">50rb</button>
                                <button type="button" class="quick-cash-btn"
                                    onclick="setQuickCash(100000)">100rb</button>
                            </div>

                            <div class="payment-input">
                                <div class="input-group">
                                    <label>Bayar</label>
                                    <input type="text" id="bayar" placeholder="Rp 0"
                                        oninput="formatInputRupiah(this); calculateKembalian();">
                                </div>
                                <div class="input-group">
                                    <label>Kembalian</label>
                                    <div class="kembalian-display">
                                        <span id="kembalian">Rp 0</span>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-success btn-checkout" onclick="processTransaction()">
                                <i class="bi bi-check2-circle"></i> Proses Transaksi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
// Submit form handler
document.getElementById('transaction-form').onsubmit = function() {
    // Set bayar value before submit
    document.getElementById('bayar-value').value = parseRupiah(document.getElementById('bayar').value);
};
</script>

<?php include 'includes/footer.php'; ?>