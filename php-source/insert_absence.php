<?php
date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json');
session_start();

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

$kodeKelas = $input['kodeKelas'] ?? null;
$idUser = $input['idUser'] ?? null;
$idAktivitas = $input['idAktivitas'] ?? null;
$status = $input['status'] ?? 'hadir';
$waktu = $input['waktuAbsen'] ?? date('Y-m-d H:i:s');

if (!$kodeKelas || !$idUser || !$idAktivitas) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing kodeKelas, idUser or idAktivitas']);
    exit;
}

try {
    $db = new SQLite3(__DIR__ . '/absen_mahasiswa.db', SQLITE3_OPEN_READWRITE);

    // Insert into Tabel_Absen (adjust column names exactly as in your DB)
    $stmt = $db->prepare('INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES (:kodeKelas, :idUser, :idAktivitas, :status, :waktu)');
    $stmt->bindValue(':kodeKelas', $kodeKelas, SQLITE3_TEXT);
    $stmt->bindValue(':idUser', $idUser, SQLITE3_TEXT);
    $stmt->bindValue(':idAktivitas', $idAktivitas, SQLITE3_TEXT);
    $stmt->bindValue(':status', $status, SQLITE3_TEXT);
    $stmt->bindValue(':waktu', $waktu, SQLITE3_TEXT);
    $res = $stmt->execute();

    $lastId = $db->lastInsertRowID();

    // Return the inserted row joined with student name (if available)
    $q = $db->prepare("
      SELECT a.id, a.Kode_Kelas, a.ID_User, a.ID_Aktivitas, a.status, a.waktu_absen,
             m.Nama_Mahasiswa AS nama
      FROM Tabel_Absen a
      LEFT JOIN Tabel_Mahasiswa m ON m.ID_User = a.ID_User
      WHERE a.id = :id
      LIMIT 1
    ");
    $q->bindValue(':id', $lastId, SQLITE3_INTEGER);
    $r = $q->execute();
    $row = $r->fetchArray(SQLITE3_ASSOC);

    if ($row) {
        echo json_encode([
            'id' => $row['id'],
            'kodeKelas' => $row['Kode_Kelas'],
            'idUser' => $row['ID_User'],
            'idAktivitas' => $row['ID_Aktivitas'],
            'status' => $row['status'],
            'waktuAbsen' => $row['waktu_absen'],
            'nama' => isset($row['nama']) ? $row['nama'] : null
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Insert succeeded but fetch failed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'DB error', 'message' => $e->getMessage()]);
}
