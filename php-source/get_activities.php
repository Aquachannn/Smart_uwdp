<?php
header('Content-Type: application/json');
session_start();

$db = new SQLite3(__DIR__ . '/absen_mahasiswa.db');

$result = $db->query('SELECT * FROM Tabel_Aktivitas');
$activities = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $activities[] = [
        'idAktivitas' => $row['ID_Aktivitas'],
        'tanggal' => $row['tanggal'],
        'aktivitas' => $row['aktivitas'],
        'status' => $row['status'] == 1 ? true : false
    ];
}

echo json_encode($activities);
?>
