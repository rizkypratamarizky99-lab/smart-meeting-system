<?php

require_once '../../config/database.php';


if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_ruangan = intval($_GET['id']);
    
    
    $stmt = $conn->prepare("DELETE FROM m_ruangan WHERE id_ruangan = ?");
    
    try {
        $stmt->execute([$id_ruangan]);
    } catch (PDOException $e) {
        
        echo "<script>alert('Gagal menghapus! Ruangan ini sedang atau pernah digunakan dalam jadwal kegiatan rapat.'); window.location='index.php';</script>";
        exit;
    }
}


header("Location: index.php");
exit;