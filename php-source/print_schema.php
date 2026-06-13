<?php
$db = new SQLite3(__DIR__ . '/absen_mahasiswa.db');
$res = $db->query("SELECT name, sql FROM sqlite_master WHERE type='table'");
while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    echo "=== Table: " . $row['name'] . " ===\n";
    echo $row['sql'] . "\n\n";
}
?>
