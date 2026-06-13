<?php
header('Content-Type: application/json');
session_start();

$db = new SQLite3(__DIR__ . '/absen_mahasiswa.db');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Invalid JSON input"]);
    exit;
}

$idAktivitas = $data['idAktivitas'] ?? '';
$tanggal = $data['tanggal'] ?? date('Y-m-d');
$aktivitas = $data['aktivitas'] ?? '';
$status = isset($data['status']) ? ($data['status'] ? 1 : 0) : 1;

if ($idAktivitas === '' || $aktivitas === '') {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Missing idAktivitas or aktivitas"]);
    exit;
}

try {
    // Extract Kode Kelas from ID_Aktivitas (e.g., '02-04-42-301-P-2024' -> '42-301-P-2024')
    $parts = explode('-', $idAktivitas);
    if (count($parts) >= 6) {
        $classId = implode('-', array_slice($parts, 2));
        $pattern = '%-' . $classId;
        
        // Deactivate old activities for this class
        $deactStmt = $db->prepare('UPDATE Tabel_Aktivitas SET status = 0 WHERE ID_Aktivitas LIKE :pattern');
        $deactStmt->bindValue(':pattern', $pattern, SQLITE3_TEXT);
        $deactStmt->execute();
    }

    // Insert new activity
    $stmt = $db->prepare('INSERT OR REPLACE INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES (:idAktivitas, :tanggal, :aktivitas, :status)');
    $stmt->bindValue(':idAktivitas', $idAktivitas, SQLITE3_TEXT);
    $stmt->bindValue(':tanggal', $tanggal, SQLITE3_TEXT);
    $stmt->bindValue(':aktivitas', $aktivitas, SQLITE3_TEXT);
    $stmt->bindValue(':status', $status, SQLITE3_INTEGER);
    $result = $stmt->execute();

    echo json_encode(["success" => $result ? true : false]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
