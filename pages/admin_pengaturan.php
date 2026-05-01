<?php
require_once 'config.php';

$pageTitle = 'Pengaturan';
$page = 'admin_pengaturan';

$message = '';
$error = '';

// Get current settings
$settings = getPengaturan();

// Save settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_cafe = clean($_POST['nama_cafe']);
    $alamat = clean($_POST['alamat']);
    $telepon = clean($_POST['telepon']);
    $footer_struk = clean($_POST['footer_struk']);
    
    // Handle logo upload
    $logoSql = '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['logo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newName = 'logo_' . time() . '.' . $ext;
            $uploadPath = 'uploads/' . $newName;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadPath)) {
                // Delete old logo
                if ($settings['logo'] && file_exists($settings['logo'])) {
                    unlink($settings['logo']);
                }
                $logoSql = ", logo = '$uploadPath'";
            }
        }
    }
    
    $sql = "UPDATE pengaturan SET 
            nama_cafe = '$nama_cafe', 
            alamat = '$alamat', 
            telepon = '$telepon', 
            footer_struk = '$footer_struk'
            $logoSql
            WHERE id = 1";
    
    if (mysqli_query($conn, $sql)) {
        $message = 'Pengaturan berhasil disimpan!';
        $settings = getPengaturan(); // Refresh settings
    } else {
        $error = 'Gagal menyimpan pengaturan!';
    }
}

include 'includes/header.php';
?>

<div class="app-wrapper">
    <?php include 'includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <h1 class="page-title">Pengaturan</h1>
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
                        <i class="bi bi-gear"></i>
                        Pengaturan Cafe
                    </h3>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div style="display: grid; grid-template-columns: 200px 1fr; gap: 2rem;">
                            <!-- Logo Preview -->
                            <div style="text-align: center;">
                                <div
                                    style="width: 150px; height: 150px; border: 2px dashed var(--gray-300); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; overflow: hidden;">
                                    <?php if ($settings['logo'] && file_exists($settings['logo'])): ?>
                                    <img src="<?= $settings['logo'] ?>" style="max-width: 100%; max-height: 100%;">
                                    <?php else: ?>
                                    <i class="bi bi-image" style="font-size: 3rem; color: var(--gray-300);"></i>
                                    <?php endif; ?>
                                </div>
                                <input type="file" name="logo" id="logo" accept="image/*" style="display: none;">
                                <label for="logo" class="btn btn-secondary btn-sm" style="cursor: pointer;">
                                    <i class="bi bi-upload"></i> Upload Logo
                                </label>
                            </div>

                            <!-- Form Fields -->
                            <div>
                                <div class="form-group">
                                    <label>Nama Cafe</label>
                                    <input type="text" name="nama_cafe" class="form-control"
                                        value="<?= $settings['nama_cafe'] ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control"
                                        rows="2"><?= $settings['alamat'] ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Nomor Telepon</label>
                                    <input type="text" name="telepon" class="form-control"
                                        value="<?= $settings['telepon'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Footer Struk</label>
                                    <input type="text" name="footer_struk" class="form-control"
                                        value="<?= $settings['footer_struk'] ?>">
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i> Simpan Pengaturan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>