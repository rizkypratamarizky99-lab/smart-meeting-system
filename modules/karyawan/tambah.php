<?php

require_once '../../config/database.php';

$error_message = '';
$success_message = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik           = trim($_POST['nik']);
    $nama_karyawan = trim($_POST['nama_karyawan']);
    $divisi        = trim($_POST['divisi']);

    
    if (empty($nik) || empty($nama_karyawan) || empty($divisi)) {
        $error_message = "Semua kolom data wajib diisi!";
    } else {
        
        $sqlCheck = "SELECT COUNT(*) FROM m_karyawan WHERE nik = :nik";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->execute([':nik' => $nik]);
        
        if ($stmtCheck->fetchColumn() > 0) {
            $error_message = "Gagal! Karyawan dengan NIK '" . htmlspecialchars($nik) . "' sudah terdaftar di sistem.";
        } else {
            
            $sqlInsert = "INSERT INTO m_karyawan (nik, nama_karyawan, divisi) VALUES (:nik, :nama_karyawan, :divisi)";
            $stmtInsert = $conn->prepare($sqlInsert);
            
            try {
                $stmtInsert->execute([
                    ':nik'           => $nik,
                    ':nama_karyawan' => $nama_karyawan,
                    ':divisi'        => $divisi
                ]);
                $success_message = "Data karyawan baru berhasil disimpan!";
                // Pindah halaman otomatis kembali ke tabel setelah 1.5 detik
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
    .btn-primary { background-color: #0288d1; color: white; }
    .btn-secondary { background-color: #95a5a6; color: white; }
</style>

<div class="form-box">
    <h2 style="margin-bottom: 25px; color: #2c3e50;">Tambah Data Karyawan</h2>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?= $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= $success_message; ?></div>
    <?php endif; ?>

    <form action="tambah.php" method="POST">
        <div class="form-group">
            <label>Nomor Induk Karyawan (NIK)</label>
            <input type="text" name="nik" class="form-control" placeholder="Contoh: 12345" required value="<?= $_POST['nik'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_karyawan" class="form-control" placeholder="Contoh: Wawan Sismadi" required value="<?= $_POST['nama_karyawan'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label>Divisi / Departemen</label>
            <select name="divisi" class="form-control" required>
                <option value="">-- Pilih Divisi --</option>
                <option value="IT Support" <?= (isset($_POST['divisi']) && $_POST['divisi'] == 'IT Support') ? 'selected' : ''; ?>>IT Support</option>
                <option value="Marketing" <?= (isset($_POST['divisi']) && $_POST['divisi'] == 'Marketing') ? 'selected' : ''; ?>>Marketing</option>
                <option value="Finance / HRD" <?= (isset($_POST['divisi']) && $_POST['divisi'] == 'Finance / HRD') ? 'selected' : ''; ?>>Finance / HRD</option>
                <option value="Operasional" <?= (isset($_POST['divisi']) && $_POST['divisi'] == 'Operasional') ? 'selected' : ''; ?>>Operasional</option>
            </select>
        </div>

        <div class="btn-container">
            <a href="index.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Karyawan</button>
        </div>
    </form>
</div>

<?php 

include_once '../../includes/footer.php'; 
?>