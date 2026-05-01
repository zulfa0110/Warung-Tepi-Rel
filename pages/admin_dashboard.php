<?php
require_once 'config.php';

$pageTitle = 'Dashboard';
$page = 'admin_dashboard';

// Statistik
$today = date('Y-m-d');
$month = date('Y-m');

// Total penjualan hari ini
$queryToday = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi WHERE DATE(tanggal) = '$today'");
$salesToday = mysqli_fetch_assoc($queryToday)['total'] ?? 0;

// Total penjualan bulan ini
$queryMonth = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$month'");
$salesMonth = mysqli_fetch_assoc($queryMonth)['total'] ?? 0;

// Jumlah transaksi hari ini
$queryTrxToday = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal) = '$today'");
$trxToday = mysqli_fetch_assoc($queryTrxToday)['total'] ?? 0;

// Menu terlaris
$queryBestSeller = mysqli_query($conn, "
    SELECT m.nama_menu, SUM(dt.jumlah) as total_qty 
    FROM detail_transaksi dt 
    JOIN menu m ON dt.menu_id = m.id 
    JOIN transaksi t ON dt.transaksi_id = t.id 
    WHERE DATE_FORMAT(t.tanggal, '%Y-%m') = '$month'
    GROUP BY dt.menu_id 
    ORDER BY total_qty DESC 
    LIMIT 5
");

// Data grafik 7 hari terakhir
$chartData = [];
$chartLabels = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $dateLabel = date('d M', strtotime("-$i days"));
    $queryDay = mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi WHERE DATE(tanggal) = '$date'");
    $dayTotal = mysqli_fetch_assoc($queryDay)['total'] ?? 0;
    $chartData[] = $dayTotal;
    $chartLabels[] = $dateLabel;
}

// Transaksi terakhir
$queryLatest = mysqli_query($conn, "
    SELECT t.*, u.nama_lengkap as kasir 
    FROM transaksi t 
    LEFT JOIN users u ON t.user_id = u.id 
    ORDER BY t.tanggal DESC 
    LIMIT 5
");

include 'includes/header.php';
?>

<div class="app-wrapper">
    <?php include 'includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn btn-secondary btn-sm" onclick="toggleSidebar()" style="display: none;">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title">Dashboard</h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-date">
                    <i class="bi bi-calendar3"></i>
                    <?= date('l, d F Y') ?>
                </div>
            </div>
        </header>

        <div class="content-wrapper">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= rupiah($salesToday) ?></h3>
                        <p>Penjualan Hari Ini</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= rupiah($salesMonth) ?></h3>
                        <p>Penjualan Bulan Ini</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $trxToday ?></h3>
                        <p>Transaksi Hari Ini</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon danger">
                        <i class="bi bi-star"></i>
                    </div>
                    <div class="stat-info">
                        <?php
                        $topMenu = mysqli_fetch_assoc(mysqli_query($conn, "
                            SELECT m.nama_menu 
                            FROM detail_transaksi dt 
                            JOIN menu m ON dt.menu_id = m.id 
                            GROUP BY dt.menu_id 
                            ORDER BY SUM(dt.jumlah) DESC 
                            LIMIT 1
                        "));
                        ?>
                        <h3 style="font-size: 1.25rem;"><?= $topMenu['nama_menu'] ?? '-' ?></h3>
                        <p>Menu Terlaris</p>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-bar-chart"></i>
                            Grafik Penjualan 7 Hari Terakhir
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Best Seller -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-trophy"></i>
                            Menu Terlaris Bulan Ini
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($queryBestSeller) > 0): ?>
                            <?php $rank = 1;
                            while ($item = mysqli_fetch_assoc($queryBestSeller)): ?>
                                <div
                                    style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);">
                                    <div
                                        style="width: 30px; height: 30px; background: <?= $rank <= 3 ? 'var(--primary)' : 'var(--gray-200)' ?>; color: <?= $rank <= 3 ? 'white' : 'var(--gray-600)' ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.875rem;">
                                        <?= $rank++ ?>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-weight: 600;"><?= $item['nama_menu'] ?></div>
                                    </div>
                                    <div style="font-weight: 700; color: var(--primary);">
                                        <?= $item['total_qty'] ?> pcs
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="text-align: center; color: var(--gray-400); padding: 2rem;">Belum ada data</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-clock-history"></i>
                        Transaksi Terbaru
                    </h3>
                    <a href="?p=admin_transaksi" class="btn btn-secondary btn-sm">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Kasir</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($queryLatest) > 0): ?>
                                    <?php while ($trx = mysqli_fetch_assoc($queryLatest)): ?>
                                        <tr>
                                            <td><strong><?= $trx['kode_transaksi'] ?></strong></td>
                                            <td><?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?></td>
                                            <td><?= $trx['nama_pelanggan'] ?></td>
                                            <td><?= $trx['kasir'] ?></td>
                                            <td><strong><?= rupiah($trx['total']) ?></strong></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: var(--gray-400);">Belum ada
                                            transaksi</td>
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

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: 'Penjualan',
                data: <?= json_encode($chartData) ?>,
                backgroundColor: 'rgba(99, 102, 241, 0.8)',
                borderColor: 'rgba(99, 102, 241, 1)',
                borderWidth: 1,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>