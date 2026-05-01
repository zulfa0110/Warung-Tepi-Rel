<?php
require_once 'config.php';

$pageTitle = 'Manajemen Kategori';
$page = 'admin_kategori';

// Handle actions
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;
$message = '';
$error = '';

// Delete kategori
if ($action === 'delete' && $id) {
    // Check if category has menus
    $checkMenu = mysqli_query($conn, "SELECT COUNT(*) as total FROM menu WHERE kategori_id = $id");
    $menuCount = mysqli_fetch_assoc($checkMenu)['total'];
    
    if ($menuCount > 0) {
        $error = "Tidak bisa menghapus kategori karena masih memiliki $menuCount menu!";
    } else {
        if (mysqli_query($conn, "DELETE FROM kategori WHERE id = $id")) {
            $message = 'Kategori berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus kategori!';
        }
    }
}

// Save kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori_id = $_POST['kategori_id'] ?? 0;
    $nama_kategori = clean($_POST['nama_kategori']);
    $icon = clean($_POST['icon']);
    
    if ($kategori_id) {
        // Update
        if (mysqli_query($conn, "UPDATE kategori SET nama_kategori = '$nama_kategori', icon = '$icon' WHERE id = $kategori_id")) {
            $message = 'Kategori berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui kategori!';
        }
    } else {
        // Insert
        if (mysqli_query($conn, "INSERT INTO kategori (nama_kategori, icon) VALUES ('$nama_kategori', '$icon')")) {
            $message = 'Kategori berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan kategori!';
        }
    }
}

// Get all categories
$categories = mysqli_query($conn, "
    SELECT k.*, COUNT(m.id) as total_menu 
    FROM kategori k 
    LEFT JOIN menu m ON k.id = m.kategori_id 
    GROUP BY k.id 
    ORDER BY k.nama_kategori
");

include 'includes/header.php';
?>

<div class="app-wrapper">
    <?php include 'includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <h1 class="page-title">Manajemen Kategori</h1>
            </div>
            <div class="topbar-right">
                <button class="btn btn-primary" onclick="openModal('modal-kategori')">
                    <i class="bi bi-plus-lg"></i> Tambah Kategori
                </button>
            </div>
        </header>

        <div class="content-wrapper">
            <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> <?= $message ?>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle"></i> <?= $error ?>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-tags"></i>
                        Daftar Kategori
                    </h3>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Icon</th>
                                    <th>Nama Kategori</th>
                                    <th>Total Menu</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($categories) > 0): ?>
                                <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                <tr>
                                    <td>
                                        <i class="bi <?= $cat['icon'] ?>"
                                            style="font-size: 1.5rem; color: var(--primary);"></i>
                                    </td>
                                    <td><strong><?= $cat['nama_kategori'] ?></strong></td>
                                    <td>
                                        <span class="badge badge-primary"><?= $cat['total_menu'] ?> menu</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-warning btn-sm"
                                            onclick="editKategori(<?= htmlspecialchars(json_encode($cat)) ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                            onclick="confirmDelete('?p=admin_kategori&action=delete&id=<?= $cat['id'] ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: var(--gray-400);">Belum ada
                                        kategori</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal Add/Edit Kategori -->
<div class="modal-overlay" id="modal-kategori">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title" id="modal-kategori-title">Tambah Kategori</h3>
            <button class="modal-close" onclick="closeModal('modal-kategori')">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="kategori_id" id="kategori_id">

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Icon (Bootstrap Icons)</label>
                    <select name="icon" id="icon" class="form-control">
                        <option value="bi-tag">🏷️ Tag</option>
                        <option value="bi-egg-fried">🍳 Makanan</option>
                        <option value="bi-cup-straw">🥤 Minuman Dingin</option>
                        <option value="bi-cup-hot">☕ Minuman Panas</option>
                        <option value="bi-cake">🎂 Dessert</option>
                        <option value="bi-basket">🧺 Snack</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-kategori')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editKategori(cat) {
    document.getElementById('modal-kategori-title').textContent = 'Edit Kategori';
    document.getElementById('kategori_id').value = cat.id;
    document.getElementById('nama_kategori').value = cat.nama_kategori;
    document.getElementById('icon').value = cat.icon;
    openModal('modal-kategori');
}

document.querySelector('[onclick="openModal(\'modal-kategori\')"]').addEventListener('click', function() {
    document.getElementById('modal-kategori-title').textContent = 'Tambah Kategori';
    document.getElementById('kategori_id').value = '';
    document.getElementById('nama_kategori').value = '';
    document.getElementById('icon').value = 'bi-tag';
});
</script>

<?php include 'includes/footer.php'; ?>