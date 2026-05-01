<aside class="sidebar">
    <div class="sidebar-header">
        <a href="?p=kasir" class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-cup-hot"></i>
            </div>
            <div>
                <div class="brand-text">Warlok</div>
                <div class="brand-subtitle">Tepi Rel</div>
            </div>
        </a>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>
        <ul>
            <li class="menu-item">
                <a href="?p=kasir" class="menu-link active">
                    <i class="bi bi-calculator"></i>
                    <span>Kasir / Transaksi</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['nama'] ?? 'K', 0, 1)) ?>
            </div>
            <div class="user-details">
                <div class="user-name"><?= $_SESSION['nama'] ?? 'Kasir' ?></div>
                <div class="user-role"><?= $_SESSION['role'] ?? 'kasir' ?></div>
            </div>
        </div>
        <a href="?p=logout" class="btn btn-secondary btn-sm" style="width: 100%; margin-top: 1rem;">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>
</aside>