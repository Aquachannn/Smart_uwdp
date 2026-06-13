<?php
header('Content-Type: application/json');
session_start();

$dbPath = __DIR__ . '/absen_mahasiswa.db';
if (!file_exists($dbPath)) {
    echo json_encode(["error" => "Database not found"]);
    exit;
}

$db = new SQLite3($dbPath);

// Expect kodeKelas as query param
$kodeKelas = isset($_GET['kodeKelas']) ? $_GET['kodeKelas'] : '';

if ($kodeKelas === '') {
    echo json_encode([]);
    exit;
}

/*
  This query assumes you have:
  - a table that links students to classes (e.g., Tabel_Anggota or AnggotaKelas) with columns (kodeKelas, idUser)
  - a students table (e.g., Tabel_Mahasiswa or Tabel_User) with columns matching your User interface:
    id, username, nama, role, detail, fakultas, programStudi
  Adjust table/column names to match your schema.
*/

$query = "
  SELECT m.ID_User AS id, l.Username AS username, m.Nama_Mahasiswa AS nama, l.Kode AS role,
         m.ID_User AS detail, m.Fakultas AS fakultas, m.Program_Studi AS programStudi
  FROM Tabel_Anggota_Kelas a
  JOIN Tabel_Mahasiswa m ON a.ID_User = m.ID_User
  LEFT JOIN Tabel_Login l ON m.ID_User = l.ID_User
  WHERE a.Kode_Kelas = :kodeKelas
  ORDER BY m.Nama_Mahasiswa COLLATE NOCASE
";

$stmt = $db->prepare($query);
$stmt->bindValue(':kodeKelas', $kodeKelas, SQLITE3_TEXT);

$res = $stmt->execute();

$members = [];
while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    $members[] = $row;
}

echo json_encode($members);
