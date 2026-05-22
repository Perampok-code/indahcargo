<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}
require_once 'config.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM shipments WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: admin_dashboard.php?msg=deleted');
    exit;
}

// Ambil semua data shipments
$stmt = $pdo->query("SELECT * FROM shipments ORDER BY created_at DESC");
$shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Dashboard - Indah Cargo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .sidebar .nav-item .nav-link { color: rgba(255,255,255,.8); padding: 0.75rem 1rem; }
        .sidebar .nav-item .nav-link:hover { color: #fff; background: rgba(255,255,255,.1); }
        .sidebar .nav-item .nav-link i { margin-right: 0.5rem; }
        .badge-status { font-size: 0.8rem; }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" style="min-width: 220px;">
            <a class="sidebar-brand d-flex align-items-center justify-content-center py-3" href="admin_dashboard.php">
                <div class="sidebar-brand-text mx-3">
                    <img src="img/logo_indah.jpg" alt="Logo" style="width: 130px; filter: brightness(0) invert(1);">
                </div>
            </a>
            <hr class="sidebar-divider my-0" style="border-color: rgba(255,255,255,.15);">
            <li class="nav-item active">
                <a class="nav-link" href="admin_dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin_tambah_resi.php">
                    <i class="fas fa-fw fa-plus-circle"></i>
                    <span>Tambah Resi</span>
                </a>
            </li>
            <hr class="sidebar-divider" style="border-color: rgba(255,255,255,.15);">
            <li class="nav-item">
                <a class="nav-link" href="index.php" target="_blank">
                    <i class="fas fa-fw fa-globe"></i>
                    <span>Lihat Website</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin_logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column" style="width: 100%;">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <span class="navbar-text ms-3 text-gray-600">
                        <i class="fas fa-user-shield mr-1"></i> Admin: <strong><?= htmlspecialchars($_SESSION['admin_username'] ?? 'admin') ?></strong>
                    </span>
                    <ul class="navbar-nav ms-auto me-3">
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </li>
                    </ul>
                </nav>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-boxes mr-2"></i>Daftar Resi Pengiriman</h1>
                        <a href="admin_tambah_resi.php" class="btn btn-primary shadow-sm">
                            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Resi Baru
                        </a>
                    </div>

                    <?php if (isset($_GET['msg'])): ?>
                        <?php
                        $msgMap = [
                            'deleted' => ['danger', 'Data resi berhasil dihapus.'],
                            'added' => ['success', 'Data resi baru berhasil ditambahkan.'],
                            'updated' => ['info', 'Data resi berhasil diperbarui.'],
                        ];
                        $m = $msgMap[$_GET['msg']] ?? null;
                        ?>
                        <?php if ($m): ?>
                        <div class="alert alert-<?= $m[0] ?> alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-1"></i> <?= $m[1] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <!-- Stat Cards -->
                    <div class="row mb-4">
                        <?php
                        $totalResi = count($shipments);
                        $totalDiterima = count(array_filter($shipments, fn($s) => $s['status_terakhir'] === 'Diterima'));
                        $totalProses = $totalResi - $totalDiterima;
                        ?>
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Resi</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalResi ?></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-box fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Diterima</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalDiterima ?></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Dalam Proses</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalProses ?></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-shipping-fast fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-table mr-1"></i> Data Pengiriman</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>No Resi</th>
                                            <th>Pengirim</th>
                                            <th>Penerima</th>
                                            <th>Layanan</th>
                                            <th>Status</th>
                                            <th>Tgl Kirim</th>
                                            <th style="min-width: 200px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($shipments) === 0): ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                                Belum ada data resi. <a href="admin_tambah_resi.php">Tambah sekarang</a>.
                                            </td>
                                        </tr>
                                        <?php else: ?>
                                        <?php foreach ($shipments as $i => $s): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><code><?= htmlspecialchars($s['nomor_resi']) ?></code></td>
                                            <td><?= htmlspecialchars($s['nama_pengirim']) ?></td>
                                            <td><?= htmlspecialchars($s['nama_penerima']) ?></td>
                                            <td><span class="badge bg-info text-white"><?= htmlspecialchars($s['jenis_layanan']) ?></span></td>
                                            <td>
                                                <?php
                                                $statusColors = [
                                                    'Manifest' => 'secondary',
                                                    'Proses Transit' => 'warning',
                                                    'Sedang Diantar' => 'primary',
                                                    'Diterima' => 'success',
                                                ];
                                                $color = $statusColors[$s['status_terakhir']] ?? 'dark';
                                                ?>
                                                <span class="badge bg-<?= $color ?> badge-status"><?= htmlspecialchars($s['status_terakhir']) ?></span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($s['tanggal_kirim'])) ?></td>
                                            <td>
                                                <a href="admin_edit_resi.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="admin_tracking.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-info text-white" title="Tracking">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </a>
                                                <a href="cetak_resi.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-success" title="Cetak Resi" target="_blank">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                                <a href="admin_dashboard.php?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus resi <?= htmlspecialchars($s['nomor_resi']) ?>?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Indah Cargo Expedisi <?= date('Y') ?></span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>
