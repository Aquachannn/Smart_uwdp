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

$status = $data['status'] ?? '';
$kodeKelas = $data['kodeKelas'] ?? '';
$idUser = $data['idUser'] ?? '';
$idAktivitas = $data['idAktivitas'] ?? '';

if ($status === '' || $kodeKelas === '' || $idUser === '' || $idAktivitas === '') {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Missing required fields"]);
    exit;
}

$stmt = $db->prepare('SELECT status FROM Tabel_Absen WHERE Kode_Kelas = :kodeKelas AND ID_User = :idUser AND ID_Aktivitas = :idAktivitas');
$stmt->bindValue(':kodeKelas', $kodeKelas, SQLITE3_TEXT);
$stmt->bindValue(':idUser', $idUser, SQLITE3_TEXT);
$stmt->bindValue(':idAktivitas', $idAktivitas, SQLITE3_TEXT);
$resultQuery = $stmt->execute();
$row = $resultQuery->fetchArray(SQLITE3_ASSOC);

if ($row) {
    $stmtUpdate = $db->prepare('UPDATE Tabel_Absen SET status = :status WHERE Kode_Kelas = :kodeKelas AND ID_User = :idUser AND ID_Aktivitas = :idAktivitas');
    $stmtUpdate->bindValue(':status', $status, SQLITE3_TEXT);
    $stmtUpdate->bindValue(':kodeKelas', $kodeKelas, SQLITE3_TEXT);
    $stmtUpdate->bindValue(':idUser', $idUser, SQLITE3_TEXT);
    $stmtUpdate->bindValue(':idAktivitas', $idAktivitas, SQLITE3_TEXT);
    $result = $stmtUpdate->execute();
} else {
    $stmtInsert = $db->prepare('INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES (:kodeKelas, :idUser, :idAktivitas, :status, datetime("now", "localtime"))');
    $stmtInsert->bindValue(':kodeKelas', $kodeKelas, SQLITE3_TEXT);
    $stmtInsert->bindValue(':idUser', $idUser, SQLITE3_TEXT);
    $stmtInsert->bindValue(':idAktivitas', $idAktivitas, SQLITE3_TEXT);
    $stmtInsert->bindValue(':status', $status, SQLITE3_TEXT);
    $result = $stmtInsert->execute();
}

echo json_encode(["success" => $result ? true : false]);
?>
