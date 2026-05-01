
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="?p=admin_dashboard" class="sidebar-brand">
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
                <a href="?p=admin_dashboard" class="menu-link <?= $page == 'admin_dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="?p=kasir" class="menu-link <?= $page == 'kasir' ? 'active' : '' ?>">
                    <i class="bi bi-calculator"></i>
                    <span>Kasir</span>
                </a>
            </li>
        </ul>

        <div class="menu-label">Manajemen</div>
        <ul>
            <li class="menu-item">
                <a href="?p=admin_menu" class="menu-link <?= $page == 'admin_menu' ? 'active' : '' ?>">
                    <i class="bi bi-journal-text"></i>
                    <span>Menu</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="?p=admin_kategori" class="menu-link <?= $page == 'admin_kategori' ? 'active' : '' ?>">
                    <i class="bi bi-tags"></i>
                    <span>Kategori</span>
                </a>
            </li>
        </ul>

        <div class="menu-label">Laporan</div>
        <ul>
            <li class="menu-item">
                <a href="?p=admin_laporan" class="menu-link <?= $page == 'admin_laporan' ? 'active' : '' ?>">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Laporan Penjualan</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="?p=admin_transaksi" class="menu-link <?= $page == 'admin_transaksi' ? 'active' : '' ?>">
                    <i class="bi bi-receipt"></i>
                    <span>Riwayat Transaksi</span>
                </a>
            </li>
        </ul>

        <div class="menu-label">Pengaturan</div>
        <ul>
            <li class="menu-item">
                <a href="?p=admin_pengaturan" class="menu-link <?= $page == 'admin_pengaturan' ? 'active' : '' ?>">
                    <i class="bi bi-gear"></i>
                    <span>Pengaturan</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)) ?>
            </div>
            <div class="user-details">
                <div class="user-name"><?= $_SESSION['nama'] ?? 'Admin' ?></div>
                <div class="user-role"><?= $_SESSION['role'] ?? 'admin' ?></div>
            </div>
        </div>
        <a href="?p=logout" class="btn btn-secondary btn-sm" style="width: 100%; margin-top: 1rem;">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>
</aside>