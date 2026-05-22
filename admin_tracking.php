<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
if ($id === 0) { header('Location: admin_dashboard.php'); exit; }

// Fetch shipment
$stmt = $pdo->prepare("SELECT * FROM shipments WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$s) { header('Location: admin_dashboard.php'); exit; }

$success = '';
$error = '';

// Handle add new tracking entry
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = trim($_POST['tanggal'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (empty($tanggal) || empty($lokasi) || empty($keterangan)) {
        $error = 'Semua field wajib diisi.';
    } else {
        try {
            $stmt2 = $pdo->prepare("INSERT INTO tracking_history (shipment_id, tanggal, lokasi, keterangan) VALUES (:sid, :tanggal, :lokasi, :keterangan)");
            $stmt2->execute([':sid' => $id, ':tanggal' => $tanggal, ':lokasi' => $lokasi, ':keterangan' => $keterangan]);

            // Update status terakhir di shipments
            $newStatus = $_POST['update_status'] ?? '';
            if (!empty($newStatus)) {
                $stmt3 = $pdo->prepare("UPDATE shipments SET status_terakhir = :status WHERE id = :id");
                $stmt3->execute([':status' => $newStatus, ':id' => $id]);
                $s['status_terakhir'] = $newStatus;
            }

            $success = 'Histori tracking berhasil ditambahkan.';
        } catch (PDOException $e) {
            $error = 'Gagal menambah histori: ' . $e->getMessage();
        }
    }
}

// Handle delete tracking entry
if (isset($_GET['delete_tracking'])) {
    $tid = intval($_GET['delete_tracking']);
    $stmt = $pdo->prepare("DELETE FROM tracking_history WHERE id = :id AND shipment_id = :sid");
    $stmt->execute([':id' => $tid, ':sid' => $id]);
    header("Location: admin_tracking.php?id=$id&msg=track_deleted");
    exit;
}

// Re-fetch history
$stmt4 = $pdo->prepare("SELECT * FROM tracking_history WHERE shipment_id = :id ORDER BY tanggal DESC");
$stmt4->execute([':id' => $id]);
$history = $stmt4->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tracking - <?= htmlspecialchars($s['nomor_resi']) ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .sidebar .nav-item .nav-link { color: rgba(255,255,255,.8); padding: 0.75rem 1rem; }
        .sidebar .nav-item .nav-link:hover { color: #fff; background: rgba(255,255,255,.1); }
        .sidebar .nav-item .nav-link i { margin-right: 0.5rem; }
        .timeline-item { border-left: 3px solid #4e73df; padding-left: 20px; margin-bottom: 20px; position: relative; }
        .timeline-item::before { content: ''; width: 12px; height: 12px; background: #4e73df; border-radius: 50%; position: absolute; left: -7.5px; top: 5px; }
        .timeline-item:last-child { border-left-color: #1cc88a; }
        .timeline-item:last-child::before { background: #1cc88a; }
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
                    <i class="fas fa-fw fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin_tambah_resi.php">
                    <i class="fas fa-fw fa-plus-circle"></i> <span>Tambah Resi</span>
                </a>
            </li>
            <hr class="sidebar-divider" style="border-color: rgba(255,255,255,.15);">
            <li class="nav-item">
                <a class="nav-link" href="admin_logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </li>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column" style="width: 100%;">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <span class="navbar-text ms-3 text-gray-600">
                        <i class="fas fa-map-marker-alt mr-1"></i> Monitoring Tracking: <strong><?= htmlspecialchars($s['nomor_resi']) ?></strong>
                    </span>
                </nav>

                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-route mr-2"></i>Monitoring Tracking</h1>
                        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
                    </div>

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle mr-1"></i> <?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle mr-1"></i> <?= htmlspecialchars($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'track_deleted'): ?>
                        <div class="alert alert-warning alert-dismissible fade show"><i class="fas fa-trash mr-1"></i> Histori tracking berhasil dihapus.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>

                    <!-- Ringkasan Resi -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">No Resi</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= htmlspecialchars($s['nomor_resi']) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pengirim → Penerima</div>
                                    <div class="mb-0 text-gray-800"><?= htmlspecialchars($s['nama_pengirim']) ?> → <?= htmlspecialchars($s['nama_penerima']) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <?php
                            $statusColors = ['Manifest'=>'secondary','Proses Transit'=>'warning','Sedang Diantar'=>'primary','Diterima'=>'success'];
                            $stColor = $statusColors[$s['status_terakhir']] ?? 'dark';
                            ?>
                            <div class="card border-left-<?= $stColor ?> shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-<?= $stColor ?> text-uppercase mb-1">Status Terakhir</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= htmlspecialchars($s['status_terakhir']) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Timeline -->
                        <div class="col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 bg-info text-white">
                                    <h6 class="m-0 font-weight-bold"><i class="fas fa-history mr-1"></i> Riwayat Tracking (<?= count($history) ?> entri)</h6>
                                </div>
                                <div class="card-body">
                                    <?php if (count($history) === 0): ?>
                                        <p class="text-muted text-center py-3"><i class="fas fa-inbox fa-2x d-block mb-2"></i>Belum ada histori tracking.</p>
                                    <?php else: ?>
                                        <?php foreach ($history as $h): ?>
                                        <div class="timeline-item">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <strong class="text-dark"><?= htmlspecialchars($h['keterangan']) ?></strong>
                                                    <br><small class="text-muted"><i class="fas fa-map-pin mr-1"></i><?= htmlspecialchars($h['lokasi']) ?></small>
                                                    <br><small class="text-muted"><i class="fas fa-clock mr-1"></i><?= date('d M Y, H:i', strtotime($h['tanggal'])) ?></small>
                                                </div>
                                                <a href="admin_tracking.php?id=<?= $id ?>&delete_tracking=<?= $h['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Hapus entri tracking ini?')">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Form Tambah Histori -->
                        <div class="col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 bg-success text-white">
                                    <h6 class="m-0 font-weight-bold"><i class="fas fa-plus mr-1"></i> Tambah Histori Baru</h6>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Tanggal & Waktu</label>
                                            <input type="datetime-local" class="form-control" name="tanggal" value="<?= date('Y-m-d\TH:i') ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Lokasi</label>
                                            <input type="text" class="form-control" name="lokasi" placeholder="Contoh: Jakarta - Hub Pusat" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Keterangan</label>
                                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Contoh: Paket sedang diantar oleh kurir" required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Update Status Resi</label>
                                            <select class="form-select" name="update_status">
                                                <option value="">-- Tidak ubah status --</option>
                                                <option value="Manifest">Manifest</option>
                                                <option value="Proses Transit">Proses Transit</option>
                                                <option value="Sedang Diantar">Sedang Diantar</option>
                                                <option value="Diterima">Diterima</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-plus mr-1"></i> Tambah Histori</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
