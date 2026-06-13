<?php
header('Content-Type: application/json');
session_start();

$dbPath = __DIR__ . '/absen_mahasiswa.db';
if (!file_exists($dbPath)) {
    echo json_encode(null);
    exit;
}

$db = new SQLite3($dbPath);

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if ($id === '') {
    echo json_encode(null);
    exit;
}

try {
    // Check in Tabel_Mahasiswa first
    $stmt = $db->prepare("
        SELECT m.ID_User AS id, l.Username AS username, m.Nama_Mahasiswa AS nama, l.Kode AS role,
               m.ID_User AS detail, m.Fakultas AS fakultas, m.Program_Studi AS programStudi, m.foto AS foto
        FROM Tabel_Mahasiswa m
        LEFT JOIN Tabel_Login l ON m.ID_User = l.ID_User
        WHERE m.ID_User = :id
        LIMIT 1
    ");
    $stmt->bindValue(':id', $id, SQLITE3_TEXT);
    $res = $stmt->execute();
    $row = $res->fetchArray(SQLITE3_ASSOC);

    if ($row) {
        if ($row['role'] === 'd') {
            $row['role'] = 'd';
        } else {
            $row['role'] = 'm';
        }
        echo json_encode($row);
        exit;
    }

    // Check in Tabel_Dosen
    $stmt = $db->prepare("
        SELECT d.ID_User AS id, l.Username AS username, d.Nama_Dosen AS nama, l.Kode AS role,
               d.NIP AS detail
        FROM Tabel_Dosen d
        LEFT JOIN Tabel_Login l ON d.ID_User = l.ID_User
        WHERE d.ID_User = :id
        LIMIT 1
    ");
    $stmt->bindValue(':id', $id, SQLITE3_TEXT);
    $res = $stmt->execute();
    $row = $res->fetchArray(SQLITE3_ASSOC);

    if ($row) {
        if ($row['role'] === 'd') {
            $row['role'] = 'd';
        } else {
            $row['role'] = 'm';
        }
        echo json_encode($row);
        exit;
    }

    echo json_encode(null);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
