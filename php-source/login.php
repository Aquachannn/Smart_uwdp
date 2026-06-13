<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

/**
 * SISTEM LOGIN - SQLITE3 (JSON API)
 * 
 * Cara kerja kode:
 * 1. Menerima request POST JSON untuk 'role' ('dosen' atau 'mahasiswa'), 'username', dan 'password' dari UI login.
 * 2. Mencocokkan input dengan query SQLite menggunakan prepared statements.
 *    - Jika dosen dipilih, dipastikan login dengan Kode = 'd'
 *    - Jika mahasiswa dipilih, dipastikan login dengan Kode = 'm'
 * 3. Mengirimkan JSON response dengan status success/failure
 */

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Sertakan file koneksi database
require_once 'db_connect.php';

// Definisikan variabel pesan error jika ada
$error_msg = "";
$response = [
    'success' => false,
    'message' => '',
    'user' => null
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Baca input JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    $role = isset($input['role']) ? $input['role'] : ''; // 'dosen' atau 'mahasiswa' atau 'd' atau 'm'
    $username = trim(isset($input['username']) ? $input['username'] : '');
    $password = trim(isset($input['password']) ? $input['password'] : '');
    
    // Validasi dasar
    if (empty($username) || empty($password)) {
        $response['message'] = "Username dan password tidak boleh kosong!";
        http_response_code(400);
        echo json_encode($response);
        exit;
    }
    
    // Tentukan kode role berdasarkan pilihan dosen/mahasiswa
    if ($role === 'dosen' || $role === 'd') {
        $kode_role = 'd';
    } else {
        $kode_role = 'm';
    }
    try {
        // Prepared Statement: Menghindari SQL Injection dengan mengikat parameter secara aman
        // Query mencocokkan username, password, dan kode role secara tepat
        if ($kode_role === 'm') {
            $sql = "SELECT ID_User, Username, Kode FROM Tabel_Login 
                    WHERE ID_User = :username AND Password = :password AND Kode = :kode";
        } else {
            $sql = "SELECT ID_User, Username, Kode FROM Tabel_Login 
                    WHERE Username = :username AND Password = :password AND Kode = :kode";
        }
        
        $stmt = $conn->prepare($sql);
        
        // Pengikatan parameter input ke SQLite parameter
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':kode', $kode_role, PDO::PARAM_STR);
        
        // Jalankan kueri
        $stmt->execute();
        
        // Ambil baris data
        $user = $stmt->fetch();
        
        if ($user) {
            // Berhasil login! Simpan ke session PHP
            $_SESSION['ID_User'] = $user['ID_User'];
            $_SESSION['Username'] = $user['Username'];
            $_SESSION['Role'] = $user['Kode']; // 'd' atau 'm'
            
            // Ambil tambahan info profil berdasarkan login
            if ($user['Kode'] === 'd') {
                // Ambil detail dosen
                $sql_profile = "SELECT Nama_Dosen, NIP FROM Tabel_Dosen WHERE ID_User = :id";
                $stmt_prof = $conn->prepare($sql_profile);
                $stmt_prof->bindParam(':id', $user['ID_User'], PDO::PARAM_STR);
                $stmt_prof->execute();
                $profile = $stmt_prof->fetch();
                
                $_SESSION['Nama_Lengkap'] = $profile['Nama_Dosen'];
                $_SESSION['NIP'] = $profile['NIP'];
                
                // Return JSON response
                $response['success'] = true;
                $response['message'] = 'Login berhasil!';
                $response['user'] = [
                    'id' => $user['ID_User'],
                    'username' => $user['Username'],
                    'nama' => $profile['Nama_Dosen'],
                    'role' => $user['Kode'],
                    'detail' => $profile['NIP']
                ];
            } else {
                // Ambil detail mahasiswa
                $sql_profile = "SELECT Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR, foto FROM Tabel_Mahasiswa WHERE ID_User = :id";
                $stmt_prof = $conn->prepare($sql_profile);
                $stmt_prof->bindParam(':id', $user['ID_User'], PDO::PARAM_STR);
                $stmt_prof->execute();
                $profile = $stmt_prof->fetch();
                
                $_SESSION['Nama_Lengkap'] = $profile['Nama_Mahasiswa'];
                $_SESSION['Fakultas'] = $profile['Fakultas'];
                $_SESSION['Program_Studi'] = $profile['Program_Studi'];
                $_SESSION['Kode_QR'] = $profile['Kode_QR'];
                $_SESSION['Foto'] = $profile['foto'];
                
                // Return JSON response
                $response['success'] = true;
                $response['message'] = 'Login berhasil!';
                $response['user'] = [
                    'id' => $user['ID_User'],
                    'username' => $user['Username'],
                    'nama' => $profile['Nama_Mahasiswa'],
                    'role' => $user['Kode'],
                    'detail' => $profile['Fakultas'] . ' - ' . $profile['Program_Studi'],
                    'fakultas' => $profile['Fakultas'],
                    'programStudi' => $profile['Program_Studi'],
                    'foto' => $profile['foto']
                ];
            }
            
            http_response_code(200);
            echo json_encode($response);
            exit;
        } else {
            $response['message'] = "Username, Password, atau Pilihan Role salah!";
            http_response_code(401);
            echo json_encode($response);
            exit;
        }
        
    } catch (PDOException $e) {
        // Catat log jika query bermasalah
        error_log("Login Query Error: " . $e->getMessage());
        $response['message'] = "Terjadi gangguan sistem koneksi saat masuk!";
        http_response_code(500);
        echo json_encode($response);
        exit;
    }
} else {
    $response['message'] = "Invalid request method. Use POST with JSON body.";
    http_response_code(405);
    echo json_encode($response);
    exit;
}
?>