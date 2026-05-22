<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
if ($id === 0) { echo 'ID tidak valid.'; exit; }

$stmt = $pdo->prepare("SELECT * FROM shipments WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$s) { echo 'Data resi tidak ditemukan.'; exit; }

$resi = htmlspecialchars($s['nomor_resi']);
$tgl = date('Y-m-d', strtotime($s['tanggal_kirim']));
$tujuan_raw = $s['alamat_penerima'];
// Extract kota/kabupaten from address for tujuan field
$tujuan_parts = explode(',', $tujuan_raw);
$tujuan_display = count($tujuan_parts) > 1 ? trim(end($tujuan_parts)) : trim($tujuan_raw);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Resi - <?= $resi ?></title>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 13px; 
            color: #333; 
            background: #f0f0f0;
        }
        .resi-container {
            width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 30px 35px;
            border: 1px solid #ccc;
        }

        /* Header */
        .resi-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 5px;
        }
        .resi-header .logo img { height: 55px; }
        .resi-header .company-info {
            text-align: center;
            flex: 1;
            padding: 0 15px;
        }
        .resi-header .company-info h1 {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 2px;
        }
        .resi-header .company-info .url {
            font-size: 13px;
            color: #555;
        }
        .resi-header .barcode-area {
            text-align: center;
        }
        .resi-header .barcode-area svg { display: block; margin: 0 auto; }
        .resi-header .barcode-area .resi-number {
            font-size: 14px;
            font-weight: bold;
            margin-top: 3px;
            letter-spacing: 1px;
        }

        /* Tables */
        table.resi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.resi-table th, table.resi-table td {
            border: 1px solid #999;
            padding: 7px 10px;
            text-align: left;
            vertical-align: top;
            font-size: 13px;
        }
        table.resi-table th {
            background: #e8e8e8;
            font-weight: bold;
            font-size: 12px;
        }

        /* Pengirim-Penerima split */
        .split-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .split-table td {
            border: 1px solid #999;
            padding: 0;
            vertical-align: top;
            width: 50%;
        }
        .split-table .section-header {
            font-weight: bold;
            font-size: 13px;
            padding: 7px 10px;
            background: #e8e8e8;
            border-bottom: 1px solid #999;
        }
        .split-table .section-body {
            padding: 10px 12px;
            font-size: 13px;
            line-height: 1.7;
        }
        .split-table .section-body .label {
            display: inline-block;
            width: 65px;
            font-weight: normal;
        }

        /* Barang table */
        .barang-row td { position: relative; }
        .stempel-lunas {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%) rotate(-15deg);
            border: 3px solid rgba(180, 40, 40, 0.55);
            color: rgba(180, 40, 40, 0.55);
            font-size: 18px;
            font-weight: bold;
            padding: 3px 14px;
            border-radius: 6px;
            letter-spacing: 3px;
            pointer-events: none;
        }
        .ongkir-cell { position: relative; }
        .biaya-text { color: #c00; font-weight: bold; font-size: 15px; }

        /* Footer */
        .resi-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            font-size: 13px;
            font-weight: bold;
            color: #333;
        }

        /* Print button */
        .no-print { text-align: center; margin: 15px 0; }
        .no-print button {
            padding: 10px 30px;
            font-size: 14px;
            background: #4e73df;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .no-print button:hover { background: #2e59d9; }

        /* Print styles */
        @media print {
            body { background: #fff; }
            .resi-container { 
                margin: 0; 
                border: none; 
                padding: 15px 20px;
                width: 100%;
            }
            .no-print { display: none !important; }
            table.resi-table th { 
                background: #e8e8e8 !important; 
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .split-table .section-header {
                background: #e8e8e8 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .stempel-lunas {
                border-color: rgba(180, 40, 40, 0.55) !important;
                color: rgba(180, 40, 40, 0.55) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .biaya-text {
                color: #c00 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()"><i class="fas fa-print"></i> Cetak Resi</button>
    <button onclick="window.close()" style="background:#6c757d;">Tutup</button>
</div>

<div class="resi-container">

    <!-- HEADER -->
    <div class="resi-header">
        <div class="logo">
            <img src="img/logo_indah.jpg" alt="Indah Cargo Expedisi">
        </div>
        <div class="company-info">
            <h1>INDAH CARGO EXPEDISI</h1>
            <span class="url">https://tracknow.cfd/indahcargo/</span>
        </div>
        <div class="barcode-area">
            <svg id="barcode"></svg>
            <div class="resi-number"><?= $resi ?></div>
        </div>
    </div>

    <!-- TABEL 1: Info Utama -->
    <table class="resi-table">
        <thead>
            <tr>
                <th style="width:25%;">No Resi</th>
                <th style="width:18%;">Tanggal/Waktu</th>
                <th style="width:10%;">Asal</th>
                <th style="width:35%;">Tujuan</th>
                <th style="width:12%;">Jumlah Barang</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $resi ?></td>
                <td><?= $tgl ?></td>
                <td><?= htmlspecialchars($s['asal_area'] ?? '') ?></td>
                <td><?= htmlspecialchars($tujuan_display) ?></td>
                <td><?= intval($s['jumlah_koli']) ?> Unit</td>
            </tr>
        </tbody>
    </table>

    <!-- TABEL 2: Pengirim & Penerima -->
    <table class="split-table">
        <tr>
            <td>
                <div class="section-header">Pengirim</div>
                <div class="section-body">
                    <span class="label">Nama</span> : <?= htmlspecialchars($s['nama_pengirim']) ?><br>
                    <span class="label">Alamat</span> : <?= htmlspecialchars($s['alamat_pengirim']) ?><br>
                    <span class="label">Telepon</span> : <a href="tel:<?= htmlspecialchars($s['telepon_pengirim'] ?? '') ?>"><?= htmlspecialchars($s['telepon_pengirim'] ?? '-') ?></a>
                </div>
            </td>
            <td>
                <div class="section-header">Penerima</div>
                <div class="section-body">
                    <span class="label">Nama</span> : <?= htmlspecialchars($s['nama_penerima']) ?><br>
                    <span class="label">Alamat</span> : <?= htmlspecialchars($s['alamat_penerima']) ?><br>
                    <span class="label">Telepon</span> : <a href="tel:<?= htmlspecialchars($s['telepon_penerima'] ?? '') ?>"><?= htmlspecialchars($s['telepon_penerima'] ?? '-') ?></a>
                </div>
            </td>
        </tr>
    </table>

    <!-- TABEL 3: Detail Barang & Ongkir -->
    <table class="resi-table">
        <thead>
            <tr>
                <th style="width:25%;">Jenis Barang</th>
                <th style="width:30%;">Keterangan Barang</th>
                <th style="width:20%;">Jenis Pembayaran</th>
                <th style="width:25%;">Biaya Ongkir</th>
            </tr>
        </thead>
        <tbody>
            <tr class="barang-row">
                <td><?= htmlspecialchars($s['jenis_barang'] ?? '-') ?></td>
                <td><?= htmlspecialchars($s['keterangan_barang'] ?? '-') ?></td>
                <td><?= htmlspecialchars($s['jenis_pembayaran'] ?? '-') ?></td>
                <td class="ongkir-cell">
                    <span class="biaya-text">Rp <?= number_format($s['biaya_ongkir'] ?? 0, 0, ',', '.') ?></span>
                    <?php if (($s['status_pembayaran'] ?? '') === 'LUNAS'): ?>
                    <div class="stempel-lunas">LUNAS</div>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="resi-footer">
        Lacak Paket Anda di https://tracknow.cfd/indahcargo/
    </div>

</div>

<script>
    JsBarcode("#barcode", "<?= $resi ?>", {
        format: "CODE128",
        width: 2,
        height: 45,
        displayValue: false,
        margin: 0
    });
</script>

</body>
</html>
