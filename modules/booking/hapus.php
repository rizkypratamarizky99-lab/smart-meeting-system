<?php

require_once '../../config/database.php';

$error_message = '';
$success_message = '';


if (!isset($_GET['id'])) {
    header("Location: ../../index.php");
    exit;
}

$id_booking = intval($_GET['id']);


$stmtGet = $conn->prepare("SELECT b.*, r.nama_ruangan, k.nama_karyawan 
                           FROM t_booking b
                           JOIN m_ruangan r ON b.id_ruang = r.id_ruangan
                           JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan
                           WHERE b.id_booking = ?");
$stmtGet->execute([$id_booking]);
$data = $stmtGet->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    $error_message = "Data peminjaman tidak ditemukan atau sudah dihapus!";
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $konfirmasi_teks = trim($_POST['konfirmasi_teks']);

    
    if ($konfirmasi_teks !== 'HAPUS') {
        $error_message = "Gagal! Kode konfirmasi yang Anda masukkan salah. Silakan ketik 'HAPUS' dengan huruf kapital.";
    } else {
        try {
            
            $conn->beginTransaction();

            
            $log_deskripsi = "Menghapus booking ruangan '" . $data['nama_ruangan'] . "' oleh peminjam '" . $data['nama_karyawan'] . "' pada tanggal " . $data['tanggal_rapat'];

            
            $stmtDelete = $conn->prepare("DELETE FROM t_booking WHERE id_booking = ?");
            $stmtDelete->execute([$id_booking]);

            
            $stmtLog = $conn->prepare("INSERT INTO t_log_aktivitas (keterangan) VALUES (?)");
            $stmtLog->execute([$log_deskripsi]);

            
            $conn->commit();

            $success_message = "Data peminjaman sukses dibatalkan dan dicatat ke sistem log!";
            header("Refresh: 2; url=../../index.php");
        } catch (PDOException $e) {
            
            $conn->rollBack();
            $error_message = "Gagal memproses pembatalan: " . $e->getMessage();
        }
    }
}

include_once '../../includes/header.php';
?>

<style>
    .confirm-box { background: #fff; max-width: 500px; margin: 50px auto; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); text-align: center; }
    .warning-icon { color: #e74c3c; font-size: 48px; margin-bottom: 15px; }
    .booking-details { background: #f8f9fa; border: 1px solid #eaeded; padding: 15px; border-radius: 6px; margin: 20px 0; text-align: left; font-size: 14px; }
    .booking-details p { margin: 8px 0; color: #34495e; }
    .form-control { width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 4px; font-size: 14px; box-sizing: border-box; text-align: center; font-weight: bold; margin-top: 10px; }
    .form-control:focus { border-color: #e74c3c; outline: none; }
    .alert { padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; font-weight: bold; text-align: left; }
    .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .btn-group { display: flex; gap: 15px; justify-content: center; margin-top: 25px; }
    .btn { padding: 11px 25px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 14px; flex: 1; }
    .btn-danger { background-color: #e74c3c; color: white; }
    .btn-secondary { background-color: #95a5a6; color: white; }
</style>

<div class="confirm-box">
    <div class="warning-icon">⚠</div>
    <h2 style="color: #2c3e50; margin-bottom: 10px;">Hapus Peminjaman</h2>
    <p style="color: #7f8c8d; font-size: 14px;">Apakah Anda yakin ingin menghapus data peminjaman ini?</p>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?= $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= $success_message; ?></div>
    <?php endif; ?>

    <?php if ($data): ?>
        <div class="booking-details">
            <p><strong>Ruangan:</strong> <?= htmlspecialchars($data['nama_ruangan']); ?></p>
            <p><strong>Peminjam:</strong> <?= htmlspecialchars($data['nama_karyawan']); ?></p>
            <p><strong>Jadwal:</strong> <?= date('d M Y', strtotime($data['tanggal_rapat'])); ?> (<?= substr($data['jam_mulai'],0,5); ?> - <?= substr($data['jam_selesai'],0,5); ?>)</p>
            <p><strong>Agenda:</strong> "<?= htmlspecialchars($data['agenda']); ?>"</p>
        </div>

        <form action="" method="POST">
            <div style="margin-bottom: 20px;">
                <label style="font-size: 13px; font-weight: bold; color: #c0392b; display: block;">
                    Jika anda yakin menghapus data ini masukkan kode berikut : <strong>HAPUS</strong>
                </label>
                <input type="text" name="konfirmasi_teks" class="form-control" placeholder="Ketik HAPUS" autocomplete="off" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-danger">Hapus</button>
                <a href="../../index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php 
include_once '../../includes/footer.php'; 
?>