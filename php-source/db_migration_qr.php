<?php
$dbPath = __DIR__ . '/absen_mahasiswa.db';
try {
    $db = new PDO("sqlite:" . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "CREATE TABLE IF NOT EXISTS Tabel_QR_Session (
        ID_User TEXT NOT NULL,
        ID_Aktivitas TEXT NOT NULL,
        qr_string TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        is_used INTEGER DEFAULT 0,
        PRIMARY KEY (ID_User, ID_Aktivitas),
        FOREIGN KEY (ID_User) REFERENCES Tabel_Mahasiswa(ID_User) ON DELETE CASCADE,
        FOREIGN KEY (ID_Aktivitas) REFERENCES Tabel_Aktivitas(ID_Aktivitas) ON DELETE CASCADE
    )";
    $db->exec($sql);
    echo "Tabel_QR_Session berhasil dibuat.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
