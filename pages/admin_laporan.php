<?php
require_once 'config.php';

$pageTitle = 'Laporan Penjualan';
$page = 'admin_laporan';

// Filter date
$filterType = $_GET['filter'] ?? 'today';
$startDate = $_GET['start_date'] ?? date('Y-m-d');
$endDate = $_GET['end_date'] ?? date('Y-m-d');

// Determine date range based on filter
switch ($filterType) {
    case 'today':
        $dateCondition = "DATE(t.tanggal) = CURDATE()";
        $periodLabel = 'Hari Ini (' . date('d M Y') . ')';
        break;
    case 'yesterday':
        $dateCondition = "DATE(t.tanggal) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
        $periodLabel = 'Kemarin (' . date('d M Y', strtotime('-1 day')) . ')';
        break;
    case 'this_week':
        $dateCondition = "YEARWEEK(t.tanggal, 1) = YEARWEEK(CURDATE(), 1)";
        $periodLabel = 'Minggu Ini';
        break;
    case 'this_month':
        $dateCondition = "MONTH(t.tanggal) = MONTH(CURDATE()) AND YEAR(t.tanggal) = YEAR(CURDATE())";
        $periodLabel = 'Bulan Ini (' . date('F Y') . ')';
        break;
    case 'last_month':
        $dateCondition = "MONTH(t.tanggal) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(t.tanggal) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))";
        $periodLabel = 'Bulan Lalu (' . date('F Y', strtotime('-1 month')) . ')';
        break;
    case 'custom':
        $dateCondition = "DATE(t.tanggal) BETWEEN '$startDate' AND '$endDate'";
        $periodLabel = date('d M Y', strtotime($startDate)) . ' - ' . date('d M Y', strtotime($endDate));
        break;
    default:
        $dateCondition = "DATE(t.tanggal) = CURDATE()";
        $periodLabel = 'Hari Ini';
}

// Get summary statistics
$summaryQuery = mysqli_query($conn, "
    SELECT 
        COUNT(*) as total_transaksi,
        COALESCE(SUM(total), 0) as total_pendapatan,
        COALESCE(AVG(total), 0) as rata_rata_transaksi
    FROM transaksi t 
    WHERE $dateCondition
");
$summary = mysqli_fetch_assoc($summaryQuery);

// Get sales by category
$categoryQuery = mysqli_query($conn, "
    SELECT 
        k.nama_kategori,
        SUM(dt.jumlah) as total_qty,
        SUM(dt.subtotal) as total_sales
    FROM detail_transaksi dt
    JOIN transaksi t ON dt.transaksi_id = t.id
    JOIN menu m ON dt.menu_id = m.id
    JOIN kategori k ON m.kategori_id = k.id
    WHERE $dateCondition
    GROUP BY k.id
    ORDER BY total_sales DESC
");

// Get top selling items
$topItemsQuery = mysqli_query($conn, "
    SELECT 
        dt.nama_menu,
        SUM(dt.jumlah) as total_qty,
        SUM(dt.subtotal) as total_sales
    FROM detail_transaksi dt
    JOIN transaksi t ON dt.transaksi_id = t.id
    WHERE $dateCondition
    GROUP BY dt.menu_id
    ORDER BY total_qty DESC
    LIMIT 10
");

include 'includes/header.php';
?>

<div class="app-wrapper">
    <?php include 'includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <h1 class="page-title">Laporan Penjualan</h1>
            </div>
        </header>

        <div class="content-wrapper">
            <!-- Filter -->
            <div class="card" style="margin-bottom: 1.5rem;">
                <div class="card-body">
                    <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                        <input type="hidden" name="p" value="admin_laporan">

                        <div class="form-group" style="margin: 0;">
                            <label style="font-size: 0.875rem;">Filter Periode</label>
                            <select name="filter" class="form-control" onchange="toggleCustomDate(this.value)"
                                style="min-width: 180px;">
                                <option value="today" <?= $filterType == 'today' ? 'selected' : '' ?>>Hari Ini</option>
                                <option value="yesterday" <?= $filterType == 'yesterday' ? 'selected' : '' ?>>Kemarin
                                </option>
                                <option value="this_week" <?= $filterType == 'this_week' ? 'selected' : '' ?>>Minggu Ini
                                </option>
                                <option value="this_month" <?= $filterType == 'this_month' ? 'selected' : '' ?>>Bulan
                                    Ini</option>
                                <option value="last_month" <?= $filterType == 'last_month' ? 'selected' : '' ?>>Bulan
                                    Lalu</option>
                                <option value="custom" <?= $filterType == 'custom' ? 'selected' : '' ?>>Custom</option>
                            </select>
                        </div>

                        <div id="custom-date"
                            style="display: <?= $filterType == 'custom' ? 'flex' : 'none' ?>; gap: 1rem;">
                            <div class="form-group" style="margin: 0;">
                                <label style="font-size: 0.875rem;">Dari</label>
                                <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
                            </div>
                            <div class="form-group" style="margin: 0;">
                                <label style="font-size: 0.875rem;">Sampai</label>
                                <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-filter"></i> Filter
                        </button>
                    </form>
                </div>
            </div>

            <!-- Period Label -->
            <div style="margin-bottom: 1rem;">
                <h3 style="color: var(--gray-600);"><i class="bi bi-calendar3"></i> Periode: <?= $periodLabel ?></h3>
            </div>

            <!-- Summary Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= number_format($summary['total_transaksi']) ?></h3>
                        <p>Total Transaksi</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= rupiah($summary['total_pendapatan']) ?></h3>
                        <p>Total Pendapatan</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= rupiah($summary['rata_rata_transaksi']) ?></h3>
                        <p>Rata-rata per Transaksi</p>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Sales by Category -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-pie-chart"></i>
                            Penjualan per Kategori
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($categoryQuery) > 0): ?>
                            <div class="chart-container" style="height: 250px;">
                                <canvas id="categoryChart"></canvas>
                            </div>
                            <div style="margin-top: 1rem;">
                                <?php
                                mysqli_data_seek($categoryQuery, 0);
                                while ($cat = mysqli_fetch_assoc($categoryQuery)):
                                ?>
                                    <div
                                        style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-100);">
                                        <span><?= $cat['nama_kategori'] ?></span>
                                        <strong><?= rupiah($cat['total_sales']) ?></strong>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p style="text-align: center; color: var(--gray-400); padding: 2rem;">Tidak ada data</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Top Selling Items -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-trophy"></i>
                            Menu Terlaris
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($topItemsQuery) > 0): ?>
                            <?php $rank = 1;
                            while ($item = mysqli_fetch_assoc($topItemsQuery)): ?>
                                <div
                                    style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid var(--gray-100);">
                                    <div
                                        style="width: 30px; height: 30px; background: <?= $rank <= 3 ? 'var(--primary)' : 'var(--gray-200)' ?>; color: <?= $rank <= 3 ? 'white' : 'var(--gray-600)' ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.875rem;">
                                        <?= $rank++ ?>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-weight: 600;"><?= $item['nama_menu'] ?></div>
                                        <div style="font-size: 0.8rem; color: var(--gray-500);">Terjual:
                                            <?= $item['total_qty'] ?> pcs</div>
                                    </div>
                                    <div style="font-weight: 700; color: var(--primary);">
                                        <?= rupiah($item['total_sales']) ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="text-align: center; color: var(--gray-400); padding: 2rem;">Tidak ada data</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    function toggleCustomDate(value) {
        document.getElementById('custom-date').style.display = value === 'custom' ? 'flex' : 'none';
    }

    // Category Chart
    <?php
    mysqli_data_seek($categoryQuery, 0);
    $catLabels = [];
    $catData = [];
    while ($cat = mysqli_fetch_assoc($categoryQuery)) {
        $catLabels[] = $cat['nama_kategori'];
        $catData[] = $cat['total_sales'];
    }
    ?>

    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        new Chart(catCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($catLabels) ?>,
                datasets: [{
                    data: <?= json_encode($catData) ?>,
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(14, 165, 233, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
</script>

<?php include 'includes/footer.php'; ?>