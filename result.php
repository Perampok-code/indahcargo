<?php
require_once 'config.php';

$nomor_resi = isset($_GET['nomor_resi']) ? trim($_GET['nomor_resi']) : '';

if (empty($nomor_resi)) {
    echo '<div class="alert alert-warning">Nomor resi tidak boleh kosong.</div>';
    exit;
}

try {
    // Query data pengiriman
    $stmt = $pdo->prepare("SELECT * FROM shipments WHERE nomor_resi = :resi LIMIT 1");
    $stmt->execute([':resi' => $nomor_resi]);
    $shipment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$shipment) {
        echo '<div class="alert alert-danger my-3">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <strong>Resi tidak ditemukan!</strong><br>
                Nomor resi <strong>' . htmlspecialchars($nomor_resi) . '</strong> tidak terdaftar dalam sistem.
              </div>';
        exit;
    }

    // Query history tracking
    $stmt2 = $pdo->prepare("SELECT * FROM tracking_history WHERE shipment_id = :id ORDER BY tanggal DESC");
    $stmt2->execute([':id' => $shipment['id']]);
    $history = $stmt2->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Terjadi kesalahan pada database: ' . htmlspecialchars($e->getMessage()) . '</div>';
    exit;
}
?>

<!-- Centered Header -->
<div class="text-center my-4">
    <h4 style="color: #858796; font-weight: normal; font-size: 1.5rem; font-family: 'Nunito', sans-serif; margin-bottom: 2px;">Histori Pengiriman Resi:</h4>
    <h4 style="color: #858796; font-weight: normal; font-size: 1.5rem; font-family: 'Nunito', sans-serif; margin-top: 2px;"><?= htmlspecialchars($shipment['nomor_resi']) ?></h4>
</div>

<!-- Table Pengirim -->
<div class="table-responsive mb-4">
    <table class="table table-bordered mb-0 text-dark" style="border-collapse: collapse; border: 1px solid #dee2e6; font-size: 0.95rem; font-family: 'Nunito', sans-serif;">
        <tbody>
            <tr style="background-color: #efefef;">
                <td style="width: 25%; font-weight: bold; border: 1px solid #dee2e6; padding: 8px 12px; color: #2e2f37;">Pengirim</td>
                <td style="border: 1px solid #dee2e6; padding: 8px 12px; color: #5a5c69; font-weight: normal;"><?= htmlspecialchars(strtolower($shipment['nama_pengirim'])) ?></td>
            </tr>
            <tr>
                <td style="font-weight: bold; border: 1px solid #dee2e6; padding: 8px 12px; color: #858796;">Dari</td>
                <td style="border: 1px solid #dee2e6; padding: 8px 12px; color: #858796; line-height: 1.5;"><?= htmlspecialchars($shipment['alamat_pengirim']) ?></td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Table Penerima -->
<div class="table-responsive mb-4">
    <table class="table table-bordered mb-0 text-dark" style="border-collapse: collapse; border: 1px solid #dee2e6; font-size: 0.95rem; font-family: 'Nunito', sans-serif;">
        <tbody>
            <tr style="background-color: #efefef;">
                <td style="width: 25%; font-weight: bold; border: 1px solid #dee2e6; padding: 8px 12px; color: #2e2f37;">Penerima</td>
                <td style="border: 1px solid #dee2e6; padding: 8px 12px; color: #5a5c69; font-weight: normal;"><?= htmlspecialchars(strtolower($shipment['nama_penerima'])) ?></td>
            </tr>
            <tr>
                <td style="font-weight: bold; border: 1px solid #dee2e6; padding: 8px 12px; color: #858796;">Tujuan</td>
                <td style="border: 1px solid #dee2e6; padding: 8px 12px; color: #858796; line-height: 1.5;"><?= htmlspecialchars($shipment['alamat_penerima']) ?></td>
            </tr>
            <tr style="background-color: #efefef;">
                <td style="font-weight: bold; border: 1px solid #dee2e6; padding: 8px 12px; color: #2e2f37;">Telepon</td>
                <td style="border: 1px solid #dee2e6; padding: 8px 12px; color: #5a5c69;"><?= htmlspecialchars($shipment['telepon_penerima'] ?? '-') ?></td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Card Posisi Paket Saat Ini -->
<div class="card mb-4" style="border-left: 3px solid #4e73df; border-top: 1px solid #e3e6f0; border-right: 1px solid #e3e6f0; border-bottom: 1px solid #e3e6f0; border-radius: 4px; box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.05);">
    <div class="card-body py-3 px-4">
        <div style="color: #858796; font-size: 0.95rem; margin-bottom: 5px;">Posisi Paket Saat Ini</div>
        <div style="font-weight: bold; color: #858796; font-size: 1.05rem; margin-bottom: 8px; line-height: 1.4;">
            <?= count($history) > 0 ? htmlspecialchars($history[0]['keterangan']) : htmlspecialchars($shipment['status_terakhir']) ?>
        </div>
        <div style="color: #858796; font-size: 0.8rem;">
            Tanggal: <?= count($history) > 0 ? date('Y-m-d', strtotime($history[0]['tanggal'])) : date('Y-m-d', strtotime($shipment['updated_at'])) ?>
        </div>
    </div>
</div>

<!-- Card Tujuan Paket Berikutnya -->
<div class="card mb-3" style="border-left: 3px solid #4e73df; border-top: 1px solid #e3e6f0; border-right: 1px solid #e3e6f0; border-bottom: 1px solid #e3e6f0; border-radius: 4px; box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.05);">
    <div class="card-body py-3 px-4">
        <div style="color: #858796; font-size: 0.95rem; margin-bottom: 5px;">Tujuan Paket Berikutnya</div>
        <div style="font-weight: bold; color: #858796; font-size: 1.05rem; margin-bottom: 8px; line-height: 1.4;">
            <?php
            $addr_parts = explode(',', $shipment['alamat_penerima']);
            $next_destination = trim(end($addr_parts));
            echo htmlspecialchars($next_destination);
            ?>
        </div>
        <div style="color: #858796; font-size: 0.8rem;">
            Tanggal: 
        </div>
    </div>
</div>
