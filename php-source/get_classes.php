<?php
// get_classes.php
// Development: enable errors (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

// require the SQLite PDO connection file (must define $conn)
require_once __DIR__ . '/db_connect.php';

// sanity check for PDO connection
if (!isset($conn) || !($conn instanceof PDO)) {
    http_response_code(500);
    echo json_encode(['error' => 'No PDO $conn available', 'conn_type' => gettype($conn)], JSON_UNESCAPED_UNICODE);
    exit;
}

$dosenId = isset($_GET['dosenId']) ? trim($_GET['dosenId']) : null;
$mahasiswaId = isset($_GET['mahasiswaId']) ? trim($_GET['mahasiswaId']) : null;

try {
    $whereClause = "";
    if ($dosenId) {
        $whereClause = "WHERE k.ID_User = :dosenId ";
    } else if ($mahasiswaId) {
        $whereClause = "JOIN Tabel_Anggota_Kelas ak ON ak.Kode_Kelas = k.Kode_Kelas WHERE ak.ID_User = :mahasiswaId ";
    }

    $sql = "
      SELECT
        k.Kode_Kelas AS Kode_Kelas,
        k.Kode_Kelas AS kodeKelas,
        k.ID_User    AS ID_User,
        COALESCE(m.Nama_Matkul, '') AS namaMatkul,
        m.Kode_Matkul AS kodeMatkul,
        m.SKS AS sks
      FROM Tabel_Kelas k
      LEFT JOIN Tabel_Mata_Kuliah m ON substr(k.Kode_Kelas, 1, 6) = m.Kode_Matkul
      $whereClause
      ORDER BY m.Nama_Matkul, k.Kode_Kelas
    ";

    $stmt = $conn->prepare($sql);
    if ($dosenId) {
        $stmt->bindValue(':dosenId', $dosenId, PDO::PARAM_STR);
    } else if ($mahasiswaId) {
        $stmt->bindValue(':mahasiswaId', $mahasiswaId, PDO::PARAM_STR);
    }
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $formattedRows = [];
    foreach ($rows as $row) {
        $kodeKelas = $row['kodeKelas'];
        $parts = explode('-', $kodeKelas);
        $namaKelas = isset($parts[2]) ? $parts[2] : 'A';
        
        $hari = 'Senin';
        $waktu = '07:30 - 09:10';
        if ($namaKelas === 'Q') {
            $hari = 'Selasa';
            $waktu = '09:30 - 11:10';
        } else if (strpos($kodeKelas, '302') !== false) {
            $hari = 'Rabu';
            $waktu = '13:30 - 15:10';
        } else if (strpos($kodeKelas, '401') !== false) {
            $hari = 'Kamis';
            $waktu = '15:30 - 17:10';
        }

        $formattedRows[] = [
            'Kode_Kelas' => $row['Kode_Kelas'],
            'kodeKelas' => $row['kodeKelas'],
            'ID_User' => $row['ID_User'],
            'namaMatkul' => $row['namaMatkul'],
            'kodeMatkul' => $row['kodeMatkul'],
            'sks' => (int)($row['sks'] ?? 0),
            'namaKelas' => $namaKelas,
            'hari' => $hari,
            'waktu' => $waktu
        ];
    }

    echo json_encode($formattedRows, JSON_UNESCAPED_UNICODE);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
      'error' => 'Database query failed',
      'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
