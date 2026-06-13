<?php
header('Content-Type: application/json');
session_start();

$db = new SQLite3(__DIR__ . '/absen_mahasiswa.db');

// Handle both JSON payload (for React app) and regular POST form (for PHP frontend)
$data = json_decode(file_get_contents("php://input"), true);
$idAktivitas = $data['idAktivitas'] ?? $_POST['id_aktivitas'] ?? '';
$redirect = $_POST['redirect'] ?? '';

if ($idAktivitas === '') {
    if (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Missing required fields"]);
        exit;
    } else {
        die("Missing id_aktivitas");
    }
}

// Delete activity
$stmtAct = $db->prepare('DELETE FROM Tabel_Aktivitas WHERE ID_Aktivitas = :idAktivitas');
$stmtAct->bindValue(':idAktivitas', $idAktivitas, SQLITE3_TEXT);
$resultAct = $stmtAct->execute();

// Delete related absences
$stmtAbs = $db->prepare('DELETE FROM Tabel_Absen WHERE ID_Aktivitas = :idAktivitas');
$stmtAbs->bindValue(':idAktivitas', $idAktivitas, SQLITE3_TEXT);
$resultAbs = $stmtAbs->execute();

if (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    echo json_encode(["success" => true]);
} else {
    // If it's a form submission, redirect back
    if ($redirect !== '') {
        header("Location: " . $redirect);
    } else {
        echo "Data berhasil dihapus. <a href='javascript:history.back()'>Kembali</a>";
    }
}
?>
