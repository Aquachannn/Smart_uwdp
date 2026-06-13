# Panduan Integrasi PHP & SQL Server 2012 Express
### Universitas Widya Dharma Pontianak (Sistem Presensi QR)

Panduan ini menjelaskan detail arsitektur, cara instalasi driver, konfigurasi server, serta implementasi kueri database SQL Server 2012 pada lingkungan PHP.

---

## 📋 1. Prasyarat Sistem
Agar PHP dapat berkomunikasi dengan **Microsoft SQL Server 2012 Express**, Anda memerlukan:
1. **Web Server**: Apache (XAMPP) atau IIS (Windows Server).
2. **PHP Engine**: Versi 7.4, 8.0, 8.1, atau 8.2 (Direkomendasikan PHP 8.1+).
3. **Microsoft ODBC Driver for SQL Server**: Diperlukan di sistem operasi Windows agar driver SQLSRV PHP dapat berjalan.
   - [Unduh Microsoft ODBC Driver](https://learn.microsoft.com/en-us/sql/connect/odbc/download-odbc-driver-for-sql-server) (pilih ODBC Driver 11 atau yang lebih baru).
4. **Microsoft Drivers for PHP for SQL Server (SQLSRV)**: Driver extension `.dll` khusus untuk PHP.

---

## 📥 2. Unduh & Pasang Extension SQLSRV PHP
1. Unduh binary driver SQLSRV yang sesuai dengan versi PHP Anda di:
   - [Microsoft SQLSRV Drivers for PHP Official](https://learn.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server)
2. Ekstrak file zip. Anda akan melihat beragam file `.dll`. Pilih file yang sesuai dengan kriteria PHP Anda:
   - **Thread Safe (ts)**: Pilih jika Anda menggunakan Apache/XAMPP default.
   - **Non-Thread Safe (nts)**: Pilih jika Anda menggunakan IIS atau FastCGI.
   - **x64 atau x86**: Sesuaikan dengan arsitektur PHP Anda (default x64).

*Contoh nama file yang dipilih untuk PHP 8.1 X64 Thread-Safe:*
- `php_sqlsrv_81_ts_x64.dll` (Driver utama)
- `php_pdo_sqlsrv_81_ts_x64.dll` (Driver PDO - **Yang digunakan dalam kode kita**)

3. Salin kedua berkas `.dll` tersebut dan taruh di dalam folder ekstensi PHP Anda:
   - Biasanya di: `C:\xampp\php\ext\`

---

## ⚙️ 3. Konfigurasi `php.ini`
1. Buka file konfigurasi PHP utama Anda (`php.ini`).
   - Di XAMPP, Anda bisa membukanya melalui Control Panel -> Config -> PHP (php.ini).
2. Gulir ke bagian paling bawah atau cari daftar extension, lalu tambahkan baris pemicu muatan berikut:
   ```ini
   extension=php_sqlsrv_81_ts_x64.dll
   extension=php_pdo_sqlsrv_81_ts_x64.dll
   ```
   *(Sesuaikan penulisan nama file dlll dengan file yang Anda unduh dan letakkan di folder ext tadi)*
3. Simpan berkas `php.ini`.
4. **Restart Apache/Web Server** Anda melalui XAMPP Control Panel agar konfigurasi baru dimuat oleh sistem.

---

## 🗄️ 4. Menghubungkan SQL Server Express Instansi Lokal
Di dalam file `db_connect.php`, pengaturan default disandarkan pada konfigurasi SQL Server Express lokal:

```php
$serverName = "LOCALHOST\\SQLEXPRESS"; // 'SQLEXPRESS' merupakan nama instance default MS SQL Server Express
$databaseName = "AbsenWD";             // Nama Database 
$username = "sa";                      // Akun administrator bawaan (System Administrator)
$password = "password_anda_disini";    // Masukkan password akun sa Anda
```

### Langkah Mengaktifkan Otentikasi Campuran (Mixed Mode) di SQL Server:
Secara default, SQL Express terkadang hanya menyala dalam mode otentikasi Windows. Agar query login PHP menggunakan username `sa` berhasil, pastikan:
1. Buka **SQL Server Management Studio (SSMS)**.
2. Klik kanan pada nama Server Utama di Object Explorer, pilih **Properties**.
3. Di tab **Security**, ubah Server authentication menjadi **SQL Server and Windows Authentication mode**.
4. Di bagian logins, klik kanan akun `sa`, buka properties, ubah password, dan pastikan status login diatur ke **Enabled**.
5. Restart service SQL Server (melalui Windows Services atau SQL Server Configuration Manager).

---

## 🔍 5. Memasukkan Kueri Database Terkait
Kode dalam project ini ditulis agar kompatibel penuh dengan standar Microsoft SQL Server 2012:

### A. Kueri Pivot Otomatis Untuk Rekapan Absensi (`rekapan_absen.php`)
Di SQL Server 2012, jika ingin menarik data matriks kehadiran dengan kueri murni secara performant, Anda bisa mengutilisasi syntax `PIVOT` sebagai berikut:
```sql
SELECT * FROM (
    SELECT m.Nama_Mahasiswa, a.tanggal, LOWER(ab.status) as status_absen
    FROM Tabel_Anggota_Kelas ak
    JOIN Tabel_Mahasiswa m ON ak.ID_User = m.ID_User
    CROSS JOIN Tabel_Aktivitas a
    LEFT JOIN Tabel_Absen ab ON m.ID_User = ab.ID_User AND ab.ID_Aktivitas = a.ID_Aktivitas
    WHERE ak.Kode_Kelas = '42-301-P-2024'
) AS Src
PIVOT (
    MAX(status_absen)
    FOR tanggal IN ([2026-04-02], [2026-04-03], [2026-04-09])
) AS PivotTable;
```

### B. Prosedur Penyimpanan Status Absensi dari Scan QR (`dashboard_dosen.php`)
Kueri penambahan daftar absen dengan teknik Prepared Statement:
```sql
-- Query pemeriksaan keanggotaan mahasiswa di SQL Server
SELECT ak.ID_User, m.Nama_Mahasiswa 
FROM Tabel_Anggota_Kelas ak
JOIN Tabel_Mahasiswa m ON ak.ID_User = m.ID_User
WHERE ak.ID_User = :id_mhs AND ak.Kode_Kelas = :kode_kelas;

-- Query memasukkan riwayat absen dengan cap waktu saat ini
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) 
VALUES (:kode_kelas, :id_mhs, :id_akt, 'hadir', GETDATE());
```

---

*Selamat mengintegrasikan Sistem Absensi QR Universitas Widya Dharma Pontianak! Jika terjadi anomali driver, gunakan kueri `phpinfo();` untuk memeriksa apakah blok "sqlsrv" dan "pdo_sqlsrv" sudah berstatus ENABLED.*
