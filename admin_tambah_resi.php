<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_resi = trim($_POST['nomor_resi'] ?? '');
    $nama_pengirim = trim($_POST['nama_pengirim'] ?? '');
    $nama_penerima = trim($_POST['nama_penerima'] ?? '');
    $alamat_pengirim = trim($_POST['alamat_pengirim'] ?? '');
    $alamat_penerima = trim($_POST['alamat_penerima'] ?? '');
    $telepon_pengirim = trim($_POST['telepon_pengirim'] ?? '');
    $telepon_penerima = trim($_POST['telepon_penerima'] ?? '');
    $asal_area = trim($_POST['asal_area'] ?? '');
    $jenis_layanan = trim($_POST['jenis_layanan'] ?? '');
    $berat_kg = floatval($_POST['berat_kg'] ?? 0);
    $jumlah_koli = intval($_POST['jumlah_koli'] ?? 1);
    $jenis_barang = trim($_POST['jenis_barang'] ?? '');
    $keterangan_barang = trim($_POST['keterangan_barang'] ?? '');
    $jenis_pembayaran = trim($_POST['jenis_pembayaran'] ?? 'CASH');
    $biaya_ongkir = floatval($_POST['biaya_ongkir'] ?? 0);
    $status_pembayaran = trim($_POST['status_pembayaran'] ?? 'LUNAS');
    $status_terakhir = trim($_POST['status_terakhir'] ?? 'Manifest');
    $tanggal_kirim = $_POST['tanggal_kirim'] ?? date('Y-m-d\TH:i');

    if (empty($nomor_resi) || empty($nama_pengirim) || empty($nama_penerima)) {
        $error = 'Nomor resi, pengirim, dan penerima wajib diisi.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO shipments 
                (nomor_resi, nama_pengirim, nama_penerima, alamat_pengirim, alamat_penerima, 
                 telepon_pengirim, telepon_penerima, asal_area, jenis_layanan, berat_kg, jumlah_koli, 
                 jenis_barang, keterangan_barang, jenis_pembayaran, biaya_ongkir, status_pembayaran,
                 status_terakhir, tanggal_kirim)
                VALUES 
                (:nomor_resi, :nama_pengirim, :nama_penerima, :alamat_pengirim, :alamat_penerima,
                 :telepon_pengirim, :telepon_penerima, :asal_area, :jenis_layanan, :berat_kg, :jumlah_koli,
                 :jenis_barang, :keterangan_barang, :jenis_pembayaran, :biaya_ongkir, :status_pembayaran,
                 :status_terakhir, :tanggal_kirim)");
            $stmt->execute([
                ':nomor_resi' => $nomor_resi,
                ':nama_pengirim' => $nama_pengirim,
                ':nama_penerima' => $nama_penerima,
                ':alamat_pengirim' => $alamat_pengirim,
                ':alamat_penerima' => $alamat_penerima,
                ':telepon_pengirim' => $telepon_pengirim,
                ':telepon_penerima' => $telepon_penerima,
                ':asal_area' => $asal_area,
                ':jenis_layanan' => $jenis_layanan,
                ':berat_kg' => $berat_kg,
                ':jumlah_koli' => $jumlah_koli,
                ':jenis_barang' => $jenis_barang,
                ':keterangan_barang' => $keterangan_barang,
                ':jenis_pembayaran' => $jenis_pembayaran,
                ':biaya_ongkir' => $biaya_ongkir,
                ':status_pembayaran' => $status_pembayaran,
                ':status_terakhir' => $status_terakhir,
                ':tanggal_kirim' => $tanggal_kirim,
            ]);
            header('Location: admin_dashboard.php?msg=added');
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tambah Resi - Admin Indah Cargo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .sidebar .nav-item .nav-link { color: rgba(255,255,255,.8); padding: 0.75rem 1rem; }
        .sidebar .nav-item .nav-link:hover { color: #fff; background: rgba(255,255,255,.1); }
        .sidebar .nav-item .nav-link i { margin-right: 0.5rem; }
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
            <li class="nav-item">
                <a class="nav-link" href="admin_dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item active">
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

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column" style="width: 100%;">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <span class="navbar-text ms-3 text-gray-600">
                        <i class="fas fa-plus-circle mr-1"></i> Tambah Resi Baru
                    </span>
                </nav>

                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-plus-circle mr-2"></i>Tambah Resi Baru</h1>
                        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-1"></i> <?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-primary text-white">
                            <h6 class="m-0 font-weight-bold"><i class="fas fa-file-alt mr-1"></i> Form Data Pengiriman</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <!-- Nomor Resi & Tanggal -->
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Nomor Resi <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nomor_resi" placeholder="Contoh: CDX46775032952" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Tanggal Kirim</label>
                                        <input type="datetime-local" class="form-control" name="tanggal_kirim" value="<?= date('Y-m-d\TH:i') ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Asal Area</label>
                                        <input type="text" class="form-control" name="asal_area" placeholder="Contoh: 17">
                                    </div>
                                </div>

                                <hr>
                                <h6 class="text-primary fw-bold mb-3"><i class="fas fa-user mr-1"></i> Data Pengirim</h6>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Nama Pengirim <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nama_pengirim" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Telepon Pengirim</label>
                                        <input type="text" class="form-control" name="telepon_pengirim">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Alamat Pengirim</label>
                                        <textarea class="form-control" name="alamat_pengirim" rows="2"></textarea>
                                    </div>
                                </div>

                                <hr>
                                <h6 class="text-success fw-bold mb-3"><i class="fas fa-user-check mr-1"></i> Data Penerima</h6>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Nama Penerima <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nama_penerima" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Telepon Penerima</label>
                                        <input type="text" class="form-control" name="telepon_penerima">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Alamat Penerima</label>
                                        <textarea class="form-control" name="alamat_penerima" rows="2"></textarea>
                                    </div>
                                </div>

                                <hr>
                                <h6 class="text-warning fw-bold mb-3"><i class="fas fa-box mr-1"></i> Detail Barang & Pengiriman</h6>
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Jenis Layanan</label>
                                        <select class="form-select" name="jenis_layanan">
                                            <option value="DARAT">DARAT</option>
                                            <option value="UDARA">UDARA</option>
                                            <option value="LAUT">LAUT</option>
                                            <option value="CITY KURIR">CITY KURIR</option>
                                            <option value="TRUCKING">TRUCKING</option>
                                            <option value="TOWING">TOWING</option>
                                            <option value="INTERNATIONAL">INTERNATIONAL</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Berat (kg)</label>
                                        <input type="number" step="0.01" class="form-control" name="berat_kg" value="0">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Jumlah Koli/Unit</label>
                                        <input type="number" class="form-control" name="jumlah_koli" value="1">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Status</label>
                                        <select class="form-select" name="status_terakhir">
                                            <option value="Manifest">Manifest</option>
                                            <option value="Proses Transit">Proses Transit</option>
                                            <option value="Sedang Diantar">Sedang Diantar</option>
                                            <option value="Diterima">Diterima</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Jenis Barang</label>
                                        <input type="text" class="form-control" name="jenis_barang" placeholder="Contoh: Shepherd 1 pasang">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Keterangan Barang</label>
                                        <input type="text" class="form-control" name="keterangan_barang" placeholder="Contoh: Anjing peliharaan">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold">Jenis Pembayaran</label>
                                        <select class="form-select" name="jenis_pembayaran">
                                            <option value="CASH">CASH</option>
                                            <option value="VIA TRANSFER">VIA TRANSFER</option>
                                            <option value="COD">COD</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold">Biaya Ongkir</label>
                                        <input type="number" class="form-control" name="biaya_ongkir" value="0">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold">Status Bayar</label>
                                        <select class="form-select" name="status_pembayaran">
                                            <option value="LUNAS">LUNAS</option>
                                            <option value="BELUM">BELUM LUNAS</option>
                                        </select>
                                    </div>
                                </div>

                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="admin_dashboard.php" class="btn btn-secondary"><i class="fas fa-times mr-1"></i> Batal</a>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Resi</button>
                                </div>
                            </form>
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
