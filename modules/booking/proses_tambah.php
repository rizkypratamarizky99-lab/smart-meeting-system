<?php

require_once '../../config/database.php';

$error_message = '';
$success_message = '';


$stmtRuangan = $conn->query("SELECT * FROM m_ruangan ORDER BY nama_ruangan ASC");
$daftar_ruangan = $stmtRuangan->fetchAll(PDO::FETCH_ASSOC);


$stmtKaryawan = $conn->query("SELECT * FROM m_karyawan ORDER BY nama_karyawan ASC");
$daftar_karyawan = $stmtKaryawan->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_ruang      = intval($_POST['id_ruang']);
    $id_karyawan   = intval($_POST['id_karyawan']);
    $tanggal_rapat = $_POST['tanggal_rapat'];
    $jam_mulai     = $_POST['jam_mulai'];
    $jam_selesai   = $_POST['jam_selesai'];
    $agenda        = trim($_POST['agenda']);

    
    if (strtotime($jam_selesai) <= strtotime($jam_mulai)) {
        $error_message = "Gagal! Jam selesai rapat tidak boleh lebih awal atau sama dengan jam mulai.";
    } else {
        
        
        $sqlCheckRuang = "SELECT b.agenda, k.divisi 
                          FROM t_booking b
                          JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan
                          WHERE b.id_ruang = :id_ruang 
                          AND b.tanggal_rapat = :tanggal_rapat 
                          AND ((b.jam_mulai < :jam_selesai AND b.jam_selesai > :jam_mulai)) LIMIT 1";
        
        $stmtCheckRuang = $conn->prepare($sqlCheckRuang);
        $stmtCheckRuang->execute([
            ':id_ruang'       => $id_ruang,
            ':tanggal_rapat'  => $tanggal_rapat,
            ':jam_mulai'      => $jam_mulai,
            ':jam_selesai'    => $jam_selesai
        ]);
        $bentrokRuang = $stmtCheckRuang->fetch(PDO::FETCH_ASSOC);

        
        $sqlCheckUser = "SELECT COUNT(*) FROM t_booking 
                         WHERE id_karyawan = :id_karyawan 
                         AND tanggal_rapat = :tanggal_rapat 
                         AND ((jam_mulai < :jam_selesai AND jam_selesai > :jam_mulai))";
        $stmtCheckUser = $conn->prepare($sqlCheckUser);
        $stmtCheckUser->execute([
            ':id_karyawan'   => $id_karyawan,
            ':tanggal_rapat' => $tanggal_rapat,
            ':jam_mulai'     => $jam_mulai,
            ':jam_selesai'   => $jam_selesai
        ]);

        if ($bentrokRuang) {
            
            $error_message = "Maaf, ruangan sudah digunakan oleh Divisi " . htmlspecialchars($bentrokRuang['divisi']) . " untuk agenda " . htmlspecialchars($bentrokRuang['agenda']) . "!";
        } elseif ($stmtCheckUser->fetchColumn() > 0) {
            $error_message = "Gagal! Karyawan yang bersangkutan sudah memiliki jadwal booking di ruangan lain pada jam yang sama.";
        } else {
            
            $sqlInsert = "INSERT INTO t_booking (id_ruang, id_karyawan, tanggal_rapat, jam_mulai, jam_selesai, agenda) 
                          VALUES (:id_ruang, :id_karyawan, :tanggal_rapat, :jam_mulai, :jam_selesai, :agenda)";
            $stmtInsert = $conn->prepare($sqlInsert);
            
            try {
                $stmtInsert->execute([
                    ':id_ruang'       => $id_ruang,
                    ':id_karyawan'    => $id_karyawan,
                    ':tanggal_rapat'  => $tanggal_rapat,
                    ':jam_mulai'      => $jam_mulai,
                    ':jam_selesai'    => $jam_selesai,
                    ':agenda'         => $agenda
                ]);
                $success_message = "Booking ruangan berhasil dijadwalkan!";
                header("Refresh: 2; url=index.php");
            } catch (PDOException $e) {
                $error_message = "Gagal menyimpan booking: " . $e->getMessage();
            }
        }
    }
}

include_once '../../includes/header.php';
?>

<style>
    .form-box { background: #fff; max-width: 600px; margin: 30px auto; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: bold; margin-bottom: 8px; font-size: 14px; }
    .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; box-sizing: border-box; }
    .form-control:disabled { background-color: #eaeded; color: #7f8c8d; cursor: not-allowed; }
    .row-flex { display: flex; gap: 15px; }
    .row-flex .form-group { flex: 1; }
    .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; font-size: 14px; line-height: 1.5; }
    .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .btn-container { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; }
    .btn { padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 14px; }
    .btn-primary { background-color: #2ecc71; color: white; }
    .btn-secondary { background-color: #95a5a6; color: white; }
</style>

<div class="form-box">
    <h2 style="margin-bottom: 25px; color: #2c3e50;">Tambah Peminjaman</h2>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?= $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= $success_message; ?></div>
    <?php endif; ?>

    <form action="proses_tambah.php" method="POST">
        <div class="form-group">
            <label>Tanggal Rapat</label>
            <input type="date" name="tanggal_rapat" class="form-control" required value="<?= date('Y-m-d'); ?>">
        </div>

        <div class="row-flex">
            <div class="form-group">
                <label>Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control" placeholder="00:00" required>
            </div>
            <div class="form-group">
                <label>Jam Selesai</label>
                <input type="time" name="jam_selesai" class="form-control" placeholder="00:00" required>
            </div>
        </div>

        <div class="form-group">
            <label>Nama Ruangan</label>
            <select name="id_ruang" class="form-control" required>
                <option value="">Nama Ruangan</option>
                <?php foreach ($daftar_ruangan as $r): ?>
                    <option value="<?= $r['id_ruangan']; ?>"><?= htmlspecialchars($r['nama_ruangan']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Nama Peminjam</label>
            <select name="id_karyawan" id="pilih_karyawan" class="form-control" required>
                <option value="">Cari Nama Peminjam</option>
                <?php foreach ($daftar_karyawan as $k): ?>
                    <option value="<?= $k['id_karyawan']; ?>" data-divisi="<?= htmlspecialchars($k['divisi']); ?>">
                        <?= htmlspecialchars($k['nama_karyawan']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Divisi</label>
            <input type="text" id="display_divisi" class="form-control" placeholder="Divisi" disabled>
        </div>

        <div class="form-group">
            <label>Agenda</label>
            <input type="text" name="agenda" class="form-control" placeholder="Agenda" required>
        </div>

        <div class="btn-container">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
document.getElementById('pilih_karyawan').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var divisi = selectedOption.getAttribute('data-divisi');
    
    if(divisi) {
        document.getElementById('display_divisi').value = divisi;
    } else {
        document.getElementById('display_divisi').value = '';
    }
});
</script>

<?php 
include_once '../../includes/header.php'; 
?>