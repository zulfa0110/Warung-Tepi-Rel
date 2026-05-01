<?php
require_once 'config.php';

$pageTitle = 'Manajemen Menu';
$page = 'admin_menu';

// Handle actions
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;
$message = '';
$error = '';

// Delete menu
if ($action === 'delete' && $id) {
    // Get image path first
    $query = mysqli_query($conn, "SELECT gambar FROM menu WHERE id = $id");
    $menu = mysqli_fetch_assoc($query);

    if (mysqli_query($conn, "DELETE FROM menu WHERE id = $id")) {
        // Delete image file if exists
        if ($menu['gambar'] && file_exists($menu['gambar'])) {
            unlink($menu['gambar']);
        }
        $message = 'Menu berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus menu!';
    }
}

// Save menu (add/edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menu_id = $_POST['menu_id'] ?? 0;
    $nama_menu = clean($_POST['nama_menu']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $kategori_id = intval($_POST['kategori_id']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Handle image upload
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $newName = 'menu_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $uploadPath = 'uploads/menu/' . $newName;

            if (!is_dir('uploads/menu')) {
                mkdir('uploads/menu', 0777, true);
            }

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadPath)) {
                $gambar = $uploadPath;

                // Delete old image if updating
                if ($menu_id) {
                    $oldQuery = mysqli_query($conn, "SELECT gambar FROM menu WHERE id = $menu_id");
                    $oldMenu = mysqli_fetch_assoc($oldQuery);
                    if ($oldMenu['gambar'] && file_exists($oldMenu['gambar'])) {
                        unlink($oldMenu['gambar']);
                    }
                }
            }
        }
    }

    if ($menu_id) {
        // Update
        $sql = "UPDATE menu SET nama_menu = '$nama_menu', harga = $harga, stok = $stok, kategori_id = $kategori_id, is_active = $is_active";
        if ($gambar) {
            $sql .= ", gambar = '$gambar'";
        }
        $sql .= " WHERE id = $menu_id";

        if (mysqli_query($conn, $sql)) {
            $message = 'Menu berhasil diperbarui!';
        } else {
            $error = 'Gagal memperbarui menu!';
        }
    } else {
        // Insert
        $sql = "INSERT INTO menu (nama_menu, gambar, harga, stok, kategori_id, is_active) VALUES ('$nama_menu', '$gambar', $harga, $stok, $kategori_id, $is_active)";

        if (mysqli_query($conn, $sql)) {
            $message = 'Menu berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan menu!';
        }
    }
}

// Get all menu
$menus = mysqli_query($conn, "
    SELECT m.*, k.nama_kategori 
    FROM menu m 
    LEFT JOIN kategori k ON m.kategori_id = k.id 
    ORDER BY k.nama_kategori, m.nama_menu
");

// Get categories for dropdown
$categories = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");

include 'includes/header.php';
?>

<div class="app-wrapper">
    <?php include 'includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <h1 class="page-title">Manajemen Menu</h1>
            </div>
            <div class="topbar-right">
                <button class="btn btn-primary" onclick="openModal('modal-menu')">
                    <i class="bi bi-plus-lg"></i> Tambah Menu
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
                        <i class="bi bi-journal-text"></i>
                        Daftar Menu
                    </h3>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Nama Menu</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($menus) > 0): ?>
                                <?php while ($menu = mysqli_fetch_assoc($menus)): ?>
                                <tr>
                                    <td>
                                        <?php if ($menu['gambar'] && file_exists($menu['gambar'])): ?>
                                        <img src="<?= $menu['gambar'] ?>" class="menu-thumb"
                                            alt="<?= $menu['nama_menu'] ?>">
                                        <?php else: ?>
                                        <div class="menu-thumb"
                                            style="display: flex; align-items: center; justify-content: center; background: var(--gray-100);">
                                            <i class="bi bi-image" style="color: var(--gray-400);"></i>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= $menu['nama_menu'] ?></strong></td>
                                    <td>
                                        <span class="badge badge-primary"><?= $menu['nama_kategori'] ?? '-' ?></span>
                                    </td>
                                    <td><?= rupiah($menu['harga']) ?></td>
                                    <td><?= $menu['stok'] ?></td>
                                    <td>
                                        <?php if ($menu['is_active']): ?>
                                        <span class="badge badge-success">Aktif</span>
                                        <?php else: ?>
                                        <span class="badge badge-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a class="btn btn-warning btn-sm"
                                            onclick="editMenu(<?= htmlspecialchars(json_encode($menu)) ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm"
                                            onclick="confirmDelete('?p=admin_menu&action=delete&id=<?= $menu['id'] ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: var(--gray-400);">Belum ada menu
                                    </td>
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

<!-- Modal Add/Edit Menu -->
<div class="modal-overlay" id="modal-menu">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title" id="modal-menu-title">Tambah Menu</h3>
            <button class="modal-close" onclick="closeModal('modal-menu')">&times;</button>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <div class="modal-body">
                <input type="hidden" name="menu_id" id="menu_id">

                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text" name="nama_menu" id="nama_menu" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id" id="kategori_id" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <?php
                        mysqli_data_seek($categories, 0);
                        while ($cat = mysqli_fetch_assoc($categories)):
                        ?>
                        <option value="<?= $cat['id'] ?>"><?= $cat['nama_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number" name="harga" id="harga" class="form-control" required min="0">
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control" required min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                    <small style="color: var(--gray-500);">Format: JPG, PNG, GIF, WebP. Maks: 2MB</small>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_active" id="is_active" checked>
                        Menu Aktif
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-menu')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function editMenu(menu) {
    document.getElementById('modal-menu-title').textContent = 'Edit Menu';
    document.getElementById('menu_id').value = menu.id;
    document.getElementById('nama_menu').value = menu.nama_menu;
    document.getElementById('kategori_id').value = menu.kategori_id;
    document.getElementById('harga').value = menu.harga;
    document.getElementById('stok').value = menu.stok;
    document.getElementById('is_active').checked = menu.is_active == 1;
    openModal('modal-menu');
}

// Reset form when opening for new menu
document.querySelector('[onclick="openModal(\'modal-menu\')"]').addEventListener('click', function() {
    document.getElementById('modal-menu-title').textContent = 'Tambah Menu';
    document.getElementById('menu_id').value = '';
    document.getElementById('nama_menu').value = '';
    document.getElementById('kategori_id').value = '';
    document.getElementById('harga').value = '';
    document.getElementById('stok').value = '';
    document.getElementById('is_active').checked = true;
});
</script>

<?php include 'includes/footer.php'; ?>