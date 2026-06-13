<?php
/**
 * KONFIGURASI KONEKSI DATABASE - SQLITE 3
 * File ini bertugas menghubungkan PHP dengan SQLite menggunakan Driver PDO SQLite.
 *
 * Cara kerja kode:
 * 1. Mengidentifikasi path file database SQLite.
 * 2. Menggunakan PDO (PHP Data Objects) dengan driver 'sqlite' yang merupakan standar modern dan aman.
 * 3. Menetapkan mode error agar melemparkan Exception jika terjadi kesalahan query.
 * 4. SQLite tidak memerlukan server terpisah - hanya file database lokal.
 */

// Aktifkan session jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Parameter Koneksi SQLite
// Path ke file database SQLite (relatif dari folder php-source)
$dbPath = __DIR__ . '/absen_mahasiswa.db';

// Jika database tidak ada, tampilkan error
if (!file_exists($dbPath)) {
    error_log("Database file not found at: " . $dbPath);
}

try {
    // 2. Pembuatan Data Source Name (DSN) untuk driver SQLite
    $dsn = "sqlite:" . $dbPath;
    
    // 3. Instansiasi objek PDO untuk koneksi database
    $conn = new PDO($dsn, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Melempar exception jika ada query SQL yang gagal
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch data otomatis dikonversi menjadi array asosiatif
    ]);
    
    // Aktifkan foreign keys di SQLite
    $conn->exec('PRAGMA foreign_keys = ON;');
    
    // Koneksi berhasil
    // echo "Koneksi ke SQLite Berhasil!";
    
} catch (PDOException $e) {
    // 4. Penanganan Gagal Koneksi
    error_log("Database Connection Failed: " . $e->getMessage());
    die("Koneksi database gagal: " . $e->getMessage());
}

/**
 * CATATAN MIGRASI:
 * SQLite tidak memerlukan server terpisah atau kredensial. Database disimpan dalam file lokal.
 * Untuk inisialisasi database baru, gunakan script initialize_db.php yang tersedia.
 *
 * Langkah-langkah instalasi Driver:
 * 1. Download PHP Drivers for SQL Server dari situs resmi Microsoft (sesuaikan versi PHP Anda).
 * 2. Ekstrak file .dll ke direktori "ext" (contoh: C:\xampp\php\ext)
 *    Format file biasanya: php_pdo_sqlsrv_xx_ts_x64.dll atau php_sqlsrv_xx_ts_x64.dll
 * 3. Buka tulisan konfigurasi php.ini:
 *    Tambahkan dua baris berikut di bagian extensions:
 *    extension=php_sqlsrv_81_ts_x64.dll
 *    extension=php_pdo_sqlsrv_81_ts_x64.dll (sesuaikan nomor versi PHP Anda!)
 * 4. Restart server Anda (Apache / IIS / Nginx).
 */
?>
