<?php
header('Content-Type: application/json');
session_start();

$dbPath = __DIR__ . '/absen_mahasiswa.db';

try {
    $db = new SQLite3($dbPath, SQLITE3_OPEN_READONLY);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'DB open failed', 'message' => $e->getMessage()]);
    exit;
}

// Helper: get column names for a table
function getTableColumns(SQLite3 $db, string $tableName): array {
    $cols = [];
    $q = $db->query("PRAGMA table_info('$tableName')");
    if ($q === false) return $cols;
    while ($r = $q->fetchArray(SQLITE3_ASSOC)) {
        if (isset($r['name'])) $cols[] = $r['name'];
    }
    return $cols;
}

// Inspect Tabel_Mahasiswa columns
$mahasiswaCols = getTableColumns($db, 'Tabel_Mahasiswa');

// Candidate column names (common variants)
$nameCandidates = ['nama','Nama','Nama_Mahasiswa','nama_mahasiswa','NamaMahasiswa','full_name','name','student_name','nama_lengkap','Nama_Lengkap'];
$idCandidates   = ['id','ID','Id'];
$npmCandidates  = ['NPM','npm','Npm','npm_mahasiswa'];

// find first matching column helper
$findFirst = function(array $candidates, array $cols) {
    foreach ($candidates as $cand) {
        foreach ($cols as $col) {
            if (strcasecmp($cand, $col) === 0) return $col;
        }
    }
    return null;
};

$nameCol = $findFirst($nameCandidates, $mahasiswaCols);
$idCol   = $findFirst($idCandidates, $mahasiswaCols);
$npmCol  = $findFirst($npmCandidates, $mahasiswaCols);

// Fetch absences (no join)
$sql = "SELECT id, Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen FROM Tabel_Absen ORDER BY waktu_absen DESC, id DESC";
$res = $db->query($sql);
if ($res === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed', 'message' => $db->lastErrorMsg(), 'sql' => $sql]);
    exit;
}

$absences = [];

// Build lookup only if we have at least one column to match ID_USER
$lookupStmt = null;
$lookupSql = '';
$joinable = false;
$conds = [];

if ($npmCol !== null) {
    $conds[] = "\"$npmCol\" = :idUser";
}
if ($idCol !== null) {
    $conds[] = "\"$idCol\" = :idUser";
}

if (count($conds) > 0 && $nameCol !== null) {
    $lookupSql = "SELECT \"$nameCol\" AS nama FROM Tabel_Mahasiswa WHERE (" . implode(' OR ', $conds) . ") LIMIT 1";
    $lookupStmt = $db->prepare($lookupSql);
    if ($lookupStmt === false) {
        // prepare failed; disable lookup
        $lookupStmt = null;
    } else {
        $joinable = true;
    }
}

// Iterate absences and optionally lookup name per row
while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    $name = null;

    if ($joinable && $lookupStmt !== null) {
        // bind and execute safely; check results
        $lookupStmt->reset();
        $lookupStmt->bindValue(':idUser', $row['ID_User'], SQLITE3_TEXT);
        $r2 = $lookupStmt->execute();
        if ($r2 !== false) {
            $found = $r2->fetchArray(SQLITE3_ASSOC);
            if ($found && isset($found['nama'])) {
                $name = $found['nama'];
            }
            // finalize result if possible
            if (method_exists($r2, 'finalize')) {
                $r2->finalize();
            }
        }
    }

    $absences[] = [
        'id' => $row['id'],
        'kodeKelas' => $row['Kode_Kelas'],
        'idUser' => $row['ID_User'],
        'idAktivitas' => $row['ID_Aktivitas'],
        'status' => $row['status'],
        'waktuAbsen' => $row['waktu_absen'],
        'nama' => $name
    ];
}

echo json_encode($absences);
