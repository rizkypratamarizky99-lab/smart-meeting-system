<?php

require_once '../../config/database.php';

$error_message = '';
$success_message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_ruangan = trim($_POST['nama_ruangan']);
    $kapasitas    = intval($_POST['kapasitas']);
    $fasilitas    = trim($_POST['fasilitas']);

    
    if (empty($nama_ruangan) || empty($kapasitas)) {
        $error_message = "Nama ruangan dan kapasitas wajib diisi!";
    } else {
        
        $sqlCheck = "SELECT COUNT(*) FROM m_ruangan WHERE nama_ruangan = :nama_ruangan";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->execute([':nama_ruangan' => $nama_ruangan]);
        
        if ($stmtCheck->fetchColumn() > 0) {
            $error_message = "Gagal! Nama ruangan '" . htmlspecialchars($nama_ruangan) . "' sudah ada di database (Double Data Tidak Diperbolehkan).";
        } else {
            
            $sqlInsert = "INSERT INTO m_ruangan (nama_ruangan, kapasitas, fasilitas) VALUES (:nama_ruangan, :kapasitas, :fasilitas)";
            $stmtInsert = $conn->prepare($sqlInsert);
            
            try {
                $stmtInsert->execute([
                    ':nama_ruangan' => $nama_ruangan,
                    ':kapasitas'    => $kapasitas,
                    ':fasilitas'    => $fasilitas
                ]);
                $success_message = "Data ruangan berhasil ditambahkan!";
                // Redirect kembali ke halaman utama ruangan setelah 1.5 detik
                header("Refresh: 1.5; url=index.php");
            } catch (PDOException $e) {
                $error_message = "Gagal menyimpan data: " . $e->getMessage();
            }
        }
    }
}


include_once '../../includes/header.php';
?>

<style>
    .form-box { background: #fff; max-width: 500px; margin: 30px auto; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: bold; margin-bottom: 8px; font-size: 14px; }
    .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; box-sizing: border-box; }
    .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; font-size: 14px; }
    .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .btn-container { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; }
    .btn { padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 14px; }
    .btn-primary { background-color: #3498db; color: white; }
    .btn-secondary { background-color: #95a5a6; color: white; }
</style>

<div class="form-box">
    <h2 style="margin-bottom: 25px; color: #2c3e50;">Tambah Ruangan</h2>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?= $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= $success_message; ?></div>
    <?php endif; ?>

    <form action="tambah.php" method="POST">
        <div class="form-group">
            <label>Nama / Kode Ruangan</label>
            <input type="text" name="nama_ruangan" class="form-control" placeholder="Contoh: R-Jawa" required value="<?= $_POST['nama_ruangan'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label>Kapasitas (Orang)</label>
            <input type="number" name="kapasitas" class="form-control" placeholder="Contoh: 10" required value="<?= $_POST['kapasitas'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label>Daftar Fasilitas</label>
            <textarea name="fasilitas" class="form-control" rows="4" placeholder="Contoh: Proyektor, AC, TV LED, Whiteboard"><?= htmlspecialchars($_POST['fasilitas'] ?? ''); ?></textarea>
        </div>

        <div class="btn-container">
            <a href="index.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>

<?php 

include_once '../../includes/footer.php'; 
?>