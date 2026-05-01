<?php
require_once 'config.php';

$pageTitle = 'Riwayat Transaksi';
$page = 'admin_transaksi';

// Pagination
$limit = 20;
$pageNum = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($pageNum - 1) * $limit;

// Search
$search = clean($_GET['search'] ?? '');
$searchCondition = '';
if ($search) {
    $searchCondition = "WHERE t.kode_transaksi LIKE '%$search%' OR t.nama_pelanggan LIKE '%$search%'";
}

// Get total count
$countQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi t $searchCondition");
$totalRows = mysqli_fetch_assoc($countQuery)['total'];
$totalPages = ceil($totalRows / $limit);

// Get transactions
$transactions = mysqli_query($conn, "
    SELECT t.*, u.nama_lengkap as kasir 
    FROM transaksi t 
    LEFT JOIN users u ON t.user_id = u.id 
    $searchCondition
    ORDER BY t.tanggal DESC 
    LIMIT $offset, $limit
");

include 'includes/header.php';
?>

<div class="app-wrapper">
    <?php include 'includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <h1 class="page-title">Riwayat Transaksi</h1>
            </div>
            <div class="topbar-right">
                <form method="GET" class="search-box">
                    <input type="hidden" name="p" value="admin_transaksi">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" placeholder="Cari kode/pelanggan..." value="<?= $search ?>">
                </form>
            </div>
        </header>

        <div class="content-wrapper">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-receipt"></i>
                        Daftar Transaksi
                    </h3>
                    <span class="badge badge-primary"><?= $totalRows ?> transaksi</span>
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
                                    <th>Bayar</th>
                                    <th>Kembali</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($transactions) > 0): ?>
                                <?php while ($trx = mysqli_fetch_assoc($transactions)): ?>
                                <tr>
                                    <td><strong><?= $trx['kode_transaksi'] ?></strong></td>
                                    <td><?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?></td>
                                    <td><?= $trx['nama_pelanggan'] ?></td>
                                    <td><?= $trx['kasir'] ?></td>
                                    <td><strong><?= rupiah($trx['total']) ?></strong></td>
                                    <td><?= rupiah($trx['bayar']) ?></td>
                                    <td><?= rupiah($trx['kembalian']) ?></td>
                                    <td>
                                        <a href="?p=cetak_struk&id=<?= $trx['id'] ?>" target="_blank"
                                            class="btn btn-primary btn-sm">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <button class="btn btn-secondary btn-sm"
                                            onclick="showDetail(<?= $trx['id'] ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; color: var(--gray-400);">Tidak ada
                                        transaksi</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if ($totalPages > 1): ?>
                <div class="card-body" style="display: flex; justify-content: center; gap: 0.5rem;">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?p=admin_transaksi&page=<?= $i ?>&search=<?= urlencode($search) ?>"
                        class="btn <?= $i == $pageNum ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
                        <?= $i ?>
                    </a>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<!-- Modal Detail -->
<div class="modal-overlay" id="modal-detail">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Detail Transaksi</h3>
            <button class="modal-close" onclick="closeModal('modal-detail')">&times;</button>
        </div>
        <div class="modal-body" id="detail-content">
            Loading...
        </div>
    </div>
</div>

<script>
function showDetail(id) {
    openModal('modal-detail');
    fetch('?p=get_detail_transaksi&id=' + id)
        .then(response => response.text())
        .then(html => {
            document.getElementById('detail-content').innerHTML = html;
        });
}
</script>

<?php include 'includes/footer.php'; ?>