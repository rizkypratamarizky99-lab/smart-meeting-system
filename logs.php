<?php

require_once 'config/database.php';


$query = "SELECT * FROM t_log_aktivitas ORDER BY waktu_dihapus DESC";
$stmt = $conn->query($query);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);


include_once 'includes/header.php';
?>

<style>
    .log-container { max-width: 1000px; margin: 30px auto; padding: 20px; }
    .log-header { margin-bottom: 25px; }
    table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
    th { background-color: #2c3e50; color: white; font-weight: 600; }
    tr:hover { background-color: #f8f9fa; }
    .badge-delete { background-color: #fde8e8; color: #e74c3c; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; }
</style>

<div class="log-container">
    <div class="log-header">
        <h2 style="color: #2c3e50;">Log Aktivitas Sistem (Histori Hapus)</h2>
        <p style="color: #7f8c8d; font-size: 14px; margin-top: 5px;">Menampilkan daftar riwayat peminjaman ruangan yang telah dihapus dari sistem.</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th style="width: 180px;">Waktu Kejadian</th>
                <th style="width: 100px;">Aktivitas</th>
                <th>Keterangan Data Yang Dihapus</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($logs) > 0): ?>
                <?php $no = 1; foreach ($logs as $log): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= date('d M Y - H:i:s', strtotime($log['waktu_dihapus'])); ?> WIB</strong>
                        </td>
                        <td>
                            <span class="badge-delete">DELETE</span>
                        </td>
                        <td>
                            <?= htmlspecialchars($log['keterangan']); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: #999; padding: 40px 0;">Belum ada log aktivitas penghapusan data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 

include_once 'includes/footer.php'; 
?>