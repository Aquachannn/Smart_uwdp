export const phpCodeMap: Record<string, string> = {
  'db_connect.php': `<?php
/**
 * KONFIGURASI KONEKSI DATABASE - SQL SERVER 2012 / SQL EXPRESS 2012
 * File ini bertugas menghubungkan PHP dengan Microsoft SQL Server menggunakan Driver SQLSRV.
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Parameter Koneksi SQL Server Express instansi lokal
$serverName = "LOCALHOST\\\\SQLEXPRESS"; 
$databaseName = "AbsenWD";             
$username = "sa";                      
$password = "your_strong_password";    

try {
    $dsn = "sqlsrv:Server=$serverName;Database=$databaseName;ConnectionPooling=0";
    
    $conn = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
        PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8
    ]);
    
} catch (PDOException $e) {
    error_log("Database Connection Failed: " . $e->getMessage());
    die("Koneksi ke database SQL Server terganggu!");
}
?>`,

  'login.php': `<?php
/**
 * SISTEM LOGIN - PHP & SQL SERVER 2012
 */

require_once 'db_connect.php';
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = isset($_POST['user_role']) ? $_POST['user_role'] : ''; 
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (!empty($username) && !empty($password)) {
        $kode_role = ($role === 'dosen') ? 'd' : 'm';
        
        try {
            $sql = "SELECT ID_User, Username, Kode FROM Tabel_Login 
                    WHERE Username = :username AND [Password] = :password AND Kode = :kode";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':kode', $kode_role, PDO::PARAM_STR);
            $stmt->execute();
            
            $user = $stmt->fetch();
            if ($user) {
                $_SESSION['ID_User'] = $user['ID_User'];
                $_SESSION['Username'] = $user['Username'];
                $_SESSION['Role'] = $user['Kode']; 
                
                if ($user['Kode'] === 'd') {
                    $sql_profile = "SELECT Nama_Dosen, NIP FROM Tabel_Dosen WHERE ID_User = :id";
                    $stmt_prof = $conn->prepare($sql_profile);
                    $stmt_prof->bindValue(':id', $user['ID_User']);
                    $stmt_prof->execute();
                    $profile = $stmt_prof->fetch();
                    
                    $_SESSION['Nama_Lengkap'] = $profile['Nama_Dosen'];
                    $_SESSION['NIP'] = $profile['NIP'];
                    header("Location: dashboard_dosen.php");
                    exit;
                } else {
                    $sql_profile = "SELECT Nama_Mahasiswa, Fakultas, Program_Studi FROM Tabel_Mahasiswa WHERE ID_User = :id";
                    $stmt_prof = $conn->prepare($sql_profile);
                    $stmt_prof->bindValue(':id', $user['ID_User']);
                    $stmt_prof->execute();
                    $profile = $stmt_prof->fetch();
                    
                    $_SESSION['Nama_Lengkap'] = $profile['Nama_Mahasiswa'];
                    $_SESSION['Fakultas'] = $profile['Fakultas'];
                    $_SESSION['Program_Studi'] = $profile['Program_Studi'];
                    header("Location: dashboard_mahasiswa.php");
                    exit;
                }
            } else {
                $error_msg = "Username, Password, atau Pilihan Role salah!";
            }
        } catch (PDOException $e) {
            $error_msg = "Error DB: " . $e->getMessage();
        }
    }
}
?>`,

  'dashboard_dosen.php': `<?php
/**
 * REKAM DATA QR DAN ABSEN MASUK - DOSEN
 */

require_once 'db_connect.php';

if (!isset($_SESSION['ID_User']) || $_SESSION['Role'] !== 'd') {
    header("Location: login.php");
    exit;
}

$id_dosen = $_SESSION['ID_User'];

// Ambil kelas aktif yang diajar oleh dosen ini (a.status = 1)
$sql_kelas = "SELECT k.Kode_Kelas, m.Nama_Matkul, a.ID_Aktivitas 
              FROM Tabel_Kelas k
              JOIN Tabel_Mata_Kuliah m ON k.Kode_Kelas LIKE m.Kode_Matkul + '%'
              JOIN Tabel_Aktivitas a ON a.ID_Aktivitas LIKE '%' + k.Kode_Kelas
              WHERE k.ID_User = :id_dosen AND a.status = 1";
$stmt = $conn->prepare($sql_kelas);
$stmt->execute(['id_dosen' => $id_dosen]);
$kelas_aktif = $stmt->fetch();

// Proses QR scan via AJAX / POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['scanned_qr'])) {
    $scanned_qr = trim($_POST['scanned_qr']);
    $parse_qr = explode('-', $scanned_qr);
    
    if (count($parse_qr) >= 4) {
        $id_mahasiswa = $parse_qr[0];
        
        // 1. Validasi Keanggotaan Kelas
        $sql_val = "SELECT ak.ID_User, m.Nama_Mahasiswa 
                    FROM Tabel_Anggota_Kelas ak
                    JOIN Tabel_Mahasiswa m ON ak.ID_User = m.ID_User
                    WHERE ak.ID_User = :id_mhs AND ak.Kode_Kelas = :kode_kelas";
        $stmt_val = $conn->prepare($sql_val);
        $stmt_val->execute(['id_mhs' => $id_mahasiswa, 'kode_kelas' => $kelas_aktif['Kode_Kelas']]);
        $mhs = $stmt_val->fetch();
        
        if ($mhs) {
            // 2. Insert record baru ke Tabel_Absen
            $sql_ins = "INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) 
                        VALUES (:kode, :mhs, :akt, 'hadir', GETDATE())";
            $conn->prepare($sql_ins)->execute([
                'kode' => $kelas_aktif['Kode_Kelas'],
                'mhs' => $id_mahasiswa,
                'akt' => $kelas_aktif['ID_Aktivitas']
            ]);
            echo json_encode(["status" => "success", "nama" => $mhs['Nama_Mahasiswa']]);
            exit;
        }
    }
}
?>`,

  'mata_kuliah.php': `<?php
/**
 * MEMULAI KELAS ABSENSI DENGAN GEOLOCATIONAL 100M METER RADIUS
 */

require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_mulai_absen'])) {
    $kode_kelas = $_POST['kode_kelas'];
    $materi = trim($_POST['aktivitas']);
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];
    
    // Pusat Kampus UWD Pontianak
    $campus_lat = -0.026402;
    $campus_lng = 109.344449;

    // Hitung jarak Haversine
    $rad = 6371000;
    $dLat = deg2rad($lat - $campus_lat);
    $dLon = deg2rad($lng - $campus_lng);
    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($campus_lat)) * cos(deg2rad($lat)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    $distance = $rad * $c;

    if ($distance > 100) {
        $error_msg = "Anda di luar radius 100m (" . round($distance) . "m)";
    } else {
        // Matikan status dan insert aktivitas baru
        $sql = "INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) 
                VALUES (:id, GETDATE(), :materi, 1)";
        // ...
        header("Location: dashboard_dosen.php");
    }
}
?>`,

  'rekapan_absen.php': `<?php
/**
 * REKAPAN MATRIX PRESENSI DAN DOWNLOAD PDF DENGAN HTML2CANVAS & JSPDF
 */

require_once 'db_connect.php';

$kode_kelas = $_GET['class'] ?? '';

// Ambil list pertemuan / aktivitas tanggal
$sql_meetings = "SELECT DISTINCT ID_Aktivitas, tanggal FROM Tabel_Aktivitas WHERE ID_Aktivitas LIKE '%-' + :class ORDER BY tanggal ASC";
$stmt_meet = $conn->prepare($sql_meetings);
$stmt_meet->execute(['class' => $kode_kelas]);
$meetings = $stmt_meet->fetchAll();

// Cetak ke format HTML spreadsheet dengan pustaka html2canvas & jspdf untuk download langsung
?>`,

  'edit_absen_2.php': `<?php
/**
 * UPDATE STATUS ABSEN MAHASISWA SECARA INDIVIDUAL
 */

require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $id_mhs = $_POST['id_mahasiswa'];
    $id_akt = $_GET['id'];
    $status_baru = $_POST['status_baru']; // hadir/sakit/izin/alfa
    
    $sql = "UPDATE Tabel_Absen SET status = :status WHERE ID_User = :id AND ID_Aktivitas = :akt";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['status' => $status_baru, 'id' => $id_mhs, 'akt' => $id_akt]);
}
?>`,

  'dashboard_mahasiswa.php': `<?php
/**
 * PEMBUAT QR CODE DENGAN ID_USER + KODE MATKUL + NO ACAK
 */

require_once 'db_connect.php';

$id_mhs = $_SESSION['ID_User'];

if (isset($_POST['btn_generate_qr'])) {
    $random_num = mt_rand(10000000, 99999999);
    $qr_code_string = $id_mhs . "-" . $kelas_aktif['Kode_Matkul'] . "-" . $random_num;
    
    // Update ke Tabel_Mahasiswa
    $sql = "UPDATE Tabel_Mahasiswa SET Kode_QR = :qr WHERE ID_User = :id";
    $conn->prepare($sql)->execute(['qr' => $qr_code_string, 'id' => $id_mhs]);
}
?>`
};
