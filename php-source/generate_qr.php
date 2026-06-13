<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$idUser = $data['idUser'] ?? '';
$idAktivitas = $data['idAktivitas'] ?? '';
$kodeMatkul = $data['kodeMatkul'] ?? '000';

if (!$idUser || !$idAktivitas) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

try {
    // Check if QR already exists
    $stmt = $conn->prepare("SELECT * FROM Tabel_QR_Session WHERE ID_User = ? AND ID_Aktivitas = ?");
    $stmt->execute([$idUser, $idAktivitas]);
    $existing = $stmt->fetch();

    if ($existing) {
        if ($existing['is_used'] == 1) {
            echo json_encode(['success' => false, 'message' => 'Anda sudah melakukan absen untuk sesi ini.']);
            exit;
        }

        // Always return existing QR if not used (no expiration)
        echo json_encode(['success' => true, 'qrString' => $existing['qr_string']]);
        exit;
    } else {
        // Create new QR
        $newQrString = $idUser . '-' . $kodeMatkul . '-' . rand(10000000, 99999999);
        $stmtInsert = $conn->prepare("INSERT INTO Tabel_QR_Session (ID_User, ID_Aktivitas, qr_string) VALUES (?, ?, ?)");
        $stmtInsert->execute([$idUser, $idAktivitas, $newQrString]);
        
        echo json_encode(['success' => true, 'qrString' => $newQrString, 'expiresIn' => 600]);
        exit;
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
