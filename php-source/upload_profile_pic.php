<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once 'db_connect.php';

$response = [
    'success' => false,
    'message' => ''
];

// Verify request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Metode request harus POST.';
    http_response_code(405);
    echo json_encode($response);
    exit;
}

// Read input parameters
$idUser = isset($_POST['idUser']) ? trim($_POST['idUser']) : '';
if (empty($idUser)) {
    // If not in POST, check active session
    if (isset($_SESSION['ID_User'])) {
        $idUser = $_SESSION['ID_User'];
    } else {
        $response['message'] = 'ID User tidak valid atau sesi berakhir.';
        http_response_code(400);
        echo json_encode($response);
        exit;
    }
}

// Check uploaded file
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    $response['message'] = 'Gagal mengunggah file foto. Pastikan file valid.';
    http_response_code(400);
    echo json_encode($response);
    exit;
}

$file = $_FILES['foto'];
$fileName = $file['name'];
$fileTmp = $file['tmp_name'];
$fileSize = $file['size'];

// Validate file type
$allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
$fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

if (!in_array($fileExt, $allowedExts)) {
    $response['message'] = 'Format file tidak diizinkan. Gunakan JPG, JPEG, PNG, atau GIF.';
    http_response_code(400);
    echo json_encode($response);
    exit;
}

// Validate file size (max 5MB)
if ($fileSize > 5 * 1024 * 1024) {
    $response['message'] = 'Ukuran file foto maksimal 5 MB.';
    http_response_code(400);
    echo json_encode($response);
    exit;
}

// Validate MIME type
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $fileTmp);
finfo_close($finfo);

if (strpos($mimeType, 'image/') !== 0) {
    $response['message'] = 'File yang diunggah bukan gambar valid.';
    http_response_code(400);
    echo json_encode($response);
    exit;
}

// Define target directory and filename
$targetDir = __DIR__ . '/../public/uploads/profile';
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Use sanitized user ID to name the file to avoid conflict/overwriting
$newFileName = preg_replace('/[^a-zA-Z0-9_\-]/', '', $idUser) . '_' . time() . '.' . $fileExt;
$targetFilePath = $targetDir . '/' . $newFileName;
$relativeDbPath = '/uploads/profile/' . $newFileName;

// Move uploaded file to target directory
if (move_uploaded_file($fileTmp, $targetFilePath)) {
    try {
        // Update database for the student profile
        $sql = "UPDATE Tabel_Mahasiswa SET foto = :foto WHERE ID_User = :idUser";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':foto', $relativeDbPath, PDO::PARAM_STR);
        $stmt->bindParam(':idUser', $idUser, PDO::PARAM_STR);
        $stmt->execute();

        // If in session, update session as well
        if (isset($_SESSION['ID_User']) && $_SESSION['ID_User'] === $idUser) {
            $_SESSION['Foto'] = $relativeDbPath;
        }

        $response['success'] = true;
        $response['message'] = 'Foto profil berhasil diperbarui!';
        $response['foto'] = $relativeDbPath;
        http_response_code(200);
        echo json_encode($response);
        exit;
    } catch (PDOException $e) {
        $response['message'] = 'Gagal menyimpan info foto ke database: ' . $e->getMessage();
        http_response_code(500);
        echo json_encode($response);
        exit;
    }
} else {
    $response['message'] = 'Gagal memindahkan file ke direktori tujuan.';
    http_response_code(500);
    echo json_encode($response);
    exit;
}
?>
