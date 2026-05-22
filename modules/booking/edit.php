<?php

require_once '../../config/database.php';

$error_message = '';
$success_message = '';


if (!isset($_GET['id'])) {
    header("Location: ../../index.php");
    exit;
}

$id_booking = intval($_GET['id']);


$stmtGet = $conn->prepare("SELECT * FROM t_booking WHERE id_booking = ?");
$stmtGet->execute([$id_booking]);
$data = $stmtGet->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    $error_message = "Data peminjaman tidak ditemukan!";
}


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
                          AND b.id_booking != :id_booking
                          AND ((b.jam_mulai < :jam_selesai AND b.jam_selesai > :jam_mulai)) LIMIT 1";
        
        $stmtCheckRuang = $conn->prepare($sqlCheckRuang);
        $stmtCheckRuang->execute([
            ':id_ruang'       => $id_ruang,
            ':tanggal_rapat'  => $tanggal_rapat,
            ':id_booking'     => $id_booking,
            ':jam_mulai'      => $jam_mulai,
            ':jam_selesai'    => $jam_selesai
        ]);
        $bentrokRuang = $stmtCheckRuang->fetch(PDO::FETCH_ASSOC);

        
        $sqlCheckUser = "SELECT COUNT(*) FROM t_booking 
                         WHERE id_karyawan = :id_karyawan 
                         AND tanggal_rapat = :tanggal_rapat 
                         AND id_booking != :id_booking
                         AND ((jam_mulai < :jam_selesai AND jam_selesai > :jam_mulai))";
        $stmtCheckUser = $conn->prepare($sqlCheckUser);
        $stmtCheckUser->execute([
            ':id_karyawan'   => $id_karyawan,
            ':tanggal_rapat' => $tanggal_rapat,
            ':id_booking'    => $id_booking,
            ':jam_mulai'     => $jam_mulai,
            ':jam_selesai'   => $jam_selesai
        ]);

        if ($bentrokRuang) {
            $error_message = "Maaf, ruangan sudah digunakan oleh Divisi " . htmlspecialchars($bentrokRuang['divisi']) . " untuk agenda " . htmlspecialchars($bentrokRuang['agenda']) . "!";
        } elseif ($stmtCheckUser->fetchColumn() > 0) {
            $error_message = "Gagal! Karyawan yang bersangkutan sudah memiliki jadwal booking di ruangan lain pada jam yang sama.";
        } else {
            
            $sqlUpdate = "UPDATE t_booking SET 
                            id_ruang = :id_ruang, 
                            id_karyawan = :id_karyawan, 
                            tanggal_rapat = :tanggal_rapat, 
                            jam_mulai = :jam_mulai, 
                            jam_selesai = :jam_selesai, 
                            agenda = :agenda 
                          WHERE id_booking = :id_booking";
            $stmtUpdate = $conn->prepare($sqlUpdate);
            
            try {
                $stmtUpdate->execute([
                    ':id_ruang'       => $id_ruang,
                    ':id_karyawan'    => $id_karyawan,
                    ':tanggal_rapat'  => $tanggal_rapat,
                    ':jam_mulai'      => $jam_mulai,
                    ':jam_selesai'    => $jam_selesai,
                    ':agenda'         => $agenda,
                    ':id_booking'     => $id_booking
                ]);
                $success_message = "Jadwal booking berhasil diperbarui!";
                header("Refresh: 1.5; url=../../index.php");
            } catch (PDOException $e) {
                $error_message = "Gagal memperbarui booking: " . $e->getMessage();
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
    .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; font-size: 14px; }
    .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .btn-container { display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px; }
    .btn { padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 14px; }
    .btn-primary { background-color: #3498db; color: white; }
    .btn-secondary { background-color: #95a5a6; color: white; }
</style>

<div class="form-box">
    <h2 style="margin-bottom: 25px; color: #2c3e50;">Edit Peminjaman</h2>

    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?= $error_message; ?></div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= $success_message; ?></div>
    <?php endif; ?>

    <?php if ($data): ?>
    <form action="" method="POST">
        <div class="form-group">
            <label>Tanggal Rapat</label>
            <input type="date" name="tanggal_rapat" class="form-control" required value="<?= htmlspecialchars($data['tanggal_rapat']); ?>">
        </div>

        <div class="row-flex">
            <div class="form-group">
                <label>Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control" required value="<?= htmlspecialchars(substr($data['jam_mulai'], 0, 5)); ?>">
            </div>
            <div class="form-group">
                <label>Jam Selesai</label>
                <input type="time" name="jam_selesai" class="form-control" required value="<?= htmlspecialchars(substr($data['jam_selesai'], 0, 5)); ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Nama Ruangan</label>
            <select name="id_ruang" class="form-control" required>
                <?php foreach ($daftar_ruangan as $r): ?>
                    <option value="<?= $r['id_ruangan']; ?>" <?= $r['id_ruangan'] == $data['id_ruang'] ? 'selected' : ''; ?>><?= htmlspecialchars($r['nama_ruangan']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Nama Peminjam</label>
            <select name="id_karyawan" id="pilih_karyawan" class="form-control" required>
                <?php foreach ($daftar_karyawan as $k): ?>
                    <option value="<?= $k['id_karyawan']; ?>" data-divisi="<?= htmlspecialchars($k['divisi']); ?>" <?= $k['id_karyawan'] == $data['id_karyawan'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($k['nama_karyawan']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Devisi</label>
            <input type="text" id="display_divisi" class="form-control" placeholder="Devisi" disabled>
        </div>

        <div class="form-group">
            <label>Agenda</label>
            <input type="text" name="agenda" class="form-control" required value="<?= htmlspecialchars($data['agenda']); ?>">
        </div>

        <div class="btn-container">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="../../index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
    <?php endif; ?>
</div>

<script>

function setDivisi() {
    var select = document.getElementById('pilih_karyawan');
    var selectedOption = select.options[select.selectedIndex];
    if(selectedOption) {
        var divisi = selectedOption.getAttribute('data-divisi');
        document.getElementById('display_divisi').value = divisi ? divisi : '';
    }
}

document.getElementById('pilih_karyawan').addEventListener('change', setDivisi);
window.addEventListener('DOMContentLoaded', setDivisi); // Jalankan otomatis saat halaman dibuka
</script>

<?php 
include_once '../../includes/footer.php'; 
?>