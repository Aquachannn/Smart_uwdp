<?php
require_once __DIR__ . '/db_connect.php';

try {
    // Check if column already exists
    $schema = $conn->query("PRAGMA table_info(Tabel_Mahasiswa)")->fetchAll(PDO::FETCH_ASSOC);
    $columnExists = false;
    foreach ($schema as $col) {
        if ($col['name'] === 'foto') {
            $columnExists = true;
            break;
        }
    }

    if (!$columnExists) {
        $conn->exec("ALTER TABLE Tabel_Mahasiswa ADD COLUMN foto TEXT NULL");
        echo "Successfully added 'foto' column to Tabel_Mahasiswa.\n";
    } else {
        echo "Column 'foto' already exists in Tabel_Mahasiswa.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
