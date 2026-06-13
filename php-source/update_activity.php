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
$status = isset($data['status']) ? ($data['status'] ? 1 : 0) : 0;

if ($idAktivitas === '') {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Missing idAktivitas"]);
    exit;
}

try {
    $stmt = $db->prepare('UPDATE Tabel_Aktivitas SET status = :status WHERE ID_Aktivitas = :idAktivitas');
    $stmt->bindValue(':idAktivitas', $idAktivitas, SQLITE3_TEXT);
    $stmt->bindValue(':status', $status, SQLITE3_INTEGER);
    $result = $stmt->execute();

    echo json_encode(["success" => $result ? true : false]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
