<?php

require_once '../../config/database.php';


$query = "SELECT * FROM m_ruangan ORDER BY nama_ruangan ASC";
$stmt = $conn->query($query);
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);


include_once '../../includes/header.php';
?>

<style>
    .room-header {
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
        transition: background-color 0.2s;
    }
    .btn-back-dash:hover { background-color: #7f8c8d; }
    
    .btn-add-room {
        background-color: #3498db;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 14px;
        transition: background-color 0.2s;
    }
    .btn-add-room:hover { background-color: #2980b9; }

    
    .room-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
    
    .room-card {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        padding: 20px;
        border-top: 5px solid #3498db;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s;
    }
    .room-card:hover {
        transform: translateY(-5px);
    }
    .room-name {
        font-size: 18px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 10px;
    }
    .room-info {
        font-size: 14px;
        color: #555;
        margin-bottom: 8px;
    }
    .room-info strong { color: #333; }
    
    .room-facilities {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 6px;
        font-size: 13px;
        color: #666;
        margin-top: 10px;
        min-height: 60px;
    }
    
    .card-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
        border-top: 1px solid #eee;
        padding-top: 15px;
    }
    .btn-card {
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
    }
    .btn-edit { background-color: #f1c40f; color: #333; }
    .btn-delete { background-color: #e74c3c; color: white; }
</style>

<main style="max-width: 1200px; margin: 30px auto; padding: 0 20px;">
    <div class="room-header">
        <h2>Data Ruangan</h2>
        <div class="btn-group">
            <a href="../../index.php" class="btn-back-dash">⬅ Kembali ke Dashboard</a>
            <a href="tambah.php" class="btn-add-room">+ Tambah Ruangan</a>
        </div>
    </div>

    <div class="room-grid">
        <?php if (count($rooms) > 0): ?>
            <?php foreach ($rooms as $room): ?>
                <div class="room-card">
                    <div>
                        <div class="room-name"><?= htmlspecialchars($room['nama_ruangan']); ?></div>
                        
                        <?php if (isset($room['kapasitas'])): ?>
                            <div class="room-info"> Kapasitas: <strong><?= $room['kapasitas']; ?> Orang</strong></div>
                        <?php endif; ?>
                        
                        <?php if (isset($room['fasilitas'])): ?>
                            <div class="room-facilities">
                                <strong>Fasilitas:</strong><br>
                                <?= !empty($room['fasilitas']) ? htmlspecialchars($room['fasilitas']) : '<span style="color:#aaa; font-style: italic">Tidak ada fasilitas spesifik</span>'; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-actions">
                        <a href="edit.php?id=<?= $room['id_ruangan']; ?>" class="btn-card btn-edit">Edit</a>
                        <a href="hapus.php?id=<?= $room['id_ruangan']; ?>" class="btn-card btn-delete">Hapus</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; color: #999; padding: 40px 0; background: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                Belum ada data ruangan. Silakan tambah data terlebih dahulu.
            </div>
        <?php endif; ?>
    </div>
</main>

<?php 

include_once '../../includes/footer.php'; 
?>