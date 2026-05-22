<?php

require_once 'config/database.php';


$stmtCountRuang = $conn->query("SELECT COUNT(*) FROM m_ruangan");
$total_ruangan = $stmtCountRuang->fetchColumn();

$stmtCountBooking = $conn->query("SELECT COUNT(*) FROM t_booking WHERE tanggal_rapat = CURDATE()");
$ruangan_digunakan = $stmtCountBooking->fetchColumn();


$ruangan_tersedia = $total_ruangan - $ruangan_digunakan;


$stmtRuangan = $conn->query("SELECT * FROM m_ruangan ORDER BY nama_ruangan ASC");
$daftar_ruangan = $stmtRuangan->fetchAll(PDO::FETCH_ASSOC);


$queryBooking = "SELECT b.id_booking, b.tanggal_rapat, b.jam_mulai, b.jam_selesai, b.agenda,
                        r.nama_ruangan, k.nama_karyawan, k.divisi
                 FROM t_booking b
                 JOIN m_ruangan r ON b.id_ruang = r.id_ruangan
                 JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan
                 ORDER BY b.tanggal_rapat ASC, b.jam_mulai ASC";
$stmtBooking = $conn->query($queryBooking);
$bookings = $stmtBooking->fetchAll(PDO::FETCH_ASSOC);

include_once 'includes/header.php';
?>

<link rel="stylesheet" href="assets/css/style.css">

<div class="dashboard-container">
    
    <div class="stat-flex">
        <div class="stat-box">
            <h3>Total Ruangan</h3>
            <p><?= $total_ruangan; ?></p>
        </div>
        <div class="stat-box used">
            <h3>Ruangan Digunakan Hari Ini</h3>
            <p><?= $ruangan_digunakan; ?></p>
        </div>
        <div class="stat-box" style="border-left: 5px solid #2ecc71;">
            <h3>Ruangan Tersedia</h3>
            <p style="color: #2ecc71;"><?= $ruangan_disertai = ($ruangan_tersedia < 0) ? 0 : $ruangan_tersedia; ?></p>
        </div>
    </div>

    <div class="section-title">Daftar Ruangan Kerja Kantor</div>
    <div class="ruangan-grid">
        <?php if(count($daftar_ruangan) > 0): ?>
            <?php foreach($daftar_ruangan as $r): ?>
                <div class="ruangan-card">
                    <div class="icon">🏢</div>
                    <h4><?= htmlspecialchars($r['nama_ruangan']); ?></h4>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align:center; color:#94a3b8;">Belum ada master data ruangan.</div>
        <?php endif; ?>
    </div>

    <div class="section-title">Jadwal Penggunaan Ruangan Rapat</div>
    <div class="action-bar">
        <div class="filter-group">
            <label for="filterTanggal">Cari Berdasarkan Tanggal Rapat:</label>
            <input type="date" id="filterTanggal" class="input-date">
        </div>
        <a href="modules/booking/proses_tambah.php" class="btn btn-success">+ Tambah Peminjaman</a>
    </div>

    <div class="table-wrapper">
        <table class="main-table" id="tabelBooking">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Rapat</th>
                    <th>Jam Rapat</th>
                    <th>Nama Ruangan</th>
                    <th>Nama Karyawan</th>
                    <th>Divisi</th>
                    <th>Agenda</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="bodyTabel">
                <?php if (count($bookings) > 0): ?>
                    <?php $no = 1; foreach ($bookings as $row): ?>
                        <tr class="booking-row" data-tanggal="<?= $row['tanggal_rapat']; ?>">
                            <td><?= $no++; ?></td>
                            <td><strong><?= date('d M Y', strtotime($row['tanggal_rapat'])); ?></strong></td>
                            <td style="color: #475569; font-weight: 500;"><?= substr($row['jam_mulai'], 0, 5); ?> - <?= substr($row['jam_selesai'], 0, 5); ?></td>
                            <td><?= htmlspecialchars($row['nama_ruangan']); ?></td>
                            <td><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                            <td><span class="badge-divisi"><?= htmlspecialchars($row['divisi']); ?></span></td>
                            <td><?= htmlspecialchars($row['agenda']); ?></td>
                            <td>
                                <a href="modules/booking/edit.php?id=<?= $row['id_booking']; ?>" class="btn btn-primary">EDT</a>
                                <a href="modules/booking/hapus.php?id=<?= $row['id_booking']; ?>" class="btn btn-danger">HPS</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="rowKosong">
                        <td colspan="8" class="no-data">Belum ada data peminjaman ruangan saat ini.</td>
                    </tr>
                <?php endif; ?>
                <tr id="rowPencarianKosong" style="display: none;">
                    <td colspan="8" class="no-data" style="color: #ef4444;">Tidak ada jadwal rapat pada tanggal terpilih.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/script.js"></script>

<?php 
include_once 'includes/footer.php'; 
?>