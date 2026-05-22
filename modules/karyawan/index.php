<?php

require_once '../../config/database.php';


$query = "SELECT * FROM m_karyawan ORDER BY id_karyawan ASC";
$stmt = $conn->query($query);
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

include_once '../../includes/header.php';
?>

<style>
    .emp-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .btn-group {
        display: flex;
        gap: 10px;
    }
    .btn-back-dash {
        background-color: #95a5a6;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 14px;
    }
    .btn-back-dash:hover { background-color: #7f8c8d; }
    
    .btn-add-emp {
        background-color: #0288d1;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 14px;
    }
    .btn-add-emp:hover { background-color: #01579b; }

    table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
    th { background-color: #0288d1; color: white; font-weight: 600; }
    tr:hover { background-color: #f9f9f9; }
    
    .badge-divisi {
        background: #e1f5fe;
        color: #0288d1;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: bold;
    }

    .btn-action { padding: 5px 15px; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold; }
    .btn-edit { background-color: #f1c40f; color: #333; }
</style>

<main style="max-width: 1000px; margin: 30px auto; padding: 0 20px;">
    <div class="emp-header">
        <h2>Data Karyawan</h2>
        <div class="btn-group">
            <a href="../../index.php" class="btn-back-dash">⬅ Kembali ke Dashboard</a>
            <a href="tambah.php" class="btn-add-emp">+ Tambah Karyawan</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th style="width: 100px;">ID Karyawan</th>
                <th>Nama Lengkap</th>
                <th>Divisi / Departemen</th>
                <th style="width: 100px; text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($employees) > 0): ?>
                <?php $no = 1; foreach ($employees as $emp): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong>#<?= htmlspecialchars($emp['id_karyawan']); ?></strong></td>
                        <td><?= htmlspecialchars($emp['nama_karyawan']); ?></td>
                        <td><span class="badge-divisi"><?= htmlspecialchars($emp['divisi']); ?></span></td>
                        <td style="text-align: center;">
                            <a href="edit.php?id=<?= $emp['id_karyawan']; ?>" class="btn-action btn-edit">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #999; padding: 40px 0;">Belum ada data karyawan. Silakan tambah data terlebih dahulu.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php 
include_once '../../includes/footer.php'; 
?>