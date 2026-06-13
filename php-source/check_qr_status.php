<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$idUser = $_GET['idUser'] ?? '';
$idAktivitas = $_GET['idAktivitas'] ?? '';

if (!$idUser || !$idAktivitas) {
    echo json_encode(['isUsed' => false]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT is_used FROM Tabel_QR_Session WHERE ID_User = ? AND ID_Aktivitas = ?");
    $stmt->execute([$idUser, $idAktivitas]);
    $record = $stmt->fetch();
    
    if ($record && $record['is_used'] == 1) {
        echo json_encode(['isUsed' => true]);
    } else {
        echo json_encode(['isUsed' => false]);
    }
} catch (Exception $e) {
    echo json_encode(['isUsed' => false, 'error' => $e->getMessage()]);
}
?>
