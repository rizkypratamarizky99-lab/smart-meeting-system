<?php

require_once '../../config/database.php';


$queryBooking = "SELECT b.id_booking, b.tanggal_rapat, b.jam_mulai, b.jam_selesai, b.agenda,
                        r.nama_ruangan, k.nama_karyawan, k.divisi
                 FROM t_booking b
                 JOIN m_ruangan r ON b.id_ruang = r.id_ruangan
                 JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan
                 ORDER BY b.tanggal_rapat DESC, b.jam_mulai DESC";

try {
    $stmtBooking = $conn->query($queryBooking);
    $bookings = $stmtBooking->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Eror Query: " . $e->getMessage());
}


include_once '../../includes/header.php';
?>

<main style="padding: 20px; max-width: 1200px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2>Daftar Peminjaman Ruangan (Modul Booking)</h2>
        <a href="../../index.php" style="background-color: #34495e; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px;">« Kembali ke Dashboard</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <thead>
            <tr style="background-color: #3498db; color: white; text-align: left;">
                <th style="padding: 12px 15px;">No</th>
                <th style="padding: 12px 15px;">Waktu</th>
                <th style="padding: 12px 15px;">Nama Ruangan</th>
                <th style="padding: 12px 15px;">Nama Peminjam</th>
                <th style="padding: 12px 15px;">Divisi</th>
                <th style="padding: 12px 15px;">Agenda</th>
                <th style="padding: 12px 15px;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($bookings) > 0): ?>
                <?php $no = 1; foreach ($bookings as $row): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px 15px;"><?= $no++; ?></td>
                        <td style="padding: 12px 15px;">
                            <strong><?= date('d M Y', strtotime($row['tanggal_rapat'])); ?></strong><br>
                            <span style="color: #7f8c8d; font-size: 13px;"><?= substr($row['jam_mulai'], 0, 5); ?> - <?= substr($row['jam_selesai'], 0, 5); ?></span>
                        </td>
                        <td style="padding: 12px 15px;"><?= htmlspecialchars($row['nama_ruangan']); ?></td>
                        <td style="padding: 12px 15px;"><?= htmlspecialchars($row['nama_karyawan']); ?></td>
                        <td style="padding: 12px 15px;"><span style="background: #e1f5fe; color: #0288d1; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: 500;"><?= htmlspecialchars($row['divisi']); ?></span></td>
                        <td style="padding: 12px 15px;"><?= htmlspecialchars($row['agenda']); ?></td>
                        <td style="padding: 12px 15px;">
                            <a href="edit.php?id=<?= $row['id_booking']; ?>" style="padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold; margin-right: 5px; background-color: #f1c40f; color: #333;">EDT</a>
                            <a href="hapus.php?id=<?= $row['id_booking']; ?>" style="padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold; background-color: #e74c3c; color: white;">HPS</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #999; padding: 40px 0;">Belum ada data peminjaman ruangan saat ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php

include_once '../../includes/footer.php';
?>