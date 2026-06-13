<?php
date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json');
require_once 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$qrString = $data['qrString'] ?? '';
$idAktivitas = $data['idAktivitas'] ?? '';
$kodeKelas = $data['kodeKelas'] ?? '';

if (!$qrString || !$idAktivitas || !$kodeKelas) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

try {
    // 1. Find QR
    $stmt = $conn->prepare("SELECT * FROM Tabel_QR_Session WHERE qr_string = ? AND ID_Aktivitas = ?");
    $stmt->execute([$qrString, $idAktivitas]);
    $qrRecord = $stmt->fetch();

    if (!$qrRecord) {
        echo json_encode(['success' => false, 'message' => '⚠️ QR Code tidak valid atau bukan untuk sesi ini!']);
        exit;
    }

    if ($qrRecord['is_used'] == 1) {
        echo json_encode(['success' => false, 'message' => '⚠️ QR Code ini sudah pernah digunakan!']);
        exit;
    }

    $idUser = $qrRecord['ID_User'];

    // 3. Mark QR as used
    $stmtUpdate = $conn->prepare("UPDATE Tabel_QR_Session SET is_used = 1 WHERE qr_string = ?");
    $stmtUpdate->execute([$qrString]);

    // 4. Insert or Update Tabel_Absen
    $stmtCheck = $conn->prepare("SELECT id FROM Tabel_Absen WHERE ID_User = ? AND ID_Aktivitas = ?");
    $stmtCheck->execute([$idUser, $idAktivitas]);
    $exists = $stmtCheck->fetch();

    $timeStr = date('Y-m-d H:i'); // using local PHP time
    if ($exists) {
        $stmtAbsen = $conn->prepare("UPDATE Tabel_Absen SET status = 'hadir', waktu_absen = ? WHERE id = ?");
        $stmtAbsen->execute([$timeStr, $exists['id']]);
    } else {
        $stmtAbsen = $conn->prepare("INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES (?, ?, ?, 'hadir', ?)");
        $stmtAbsen->execute([$kodeKelas, $idUser, $idAktivitas, $timeStr]);
    }

    // Return the student data
    $stmtStudent = $conn->prepare("SELECT Nama_Mahasiswa FROM Tabel_Mahasiswa WHERE ID_User = ?");
    $stmtStudent->execute([$idUser]);
    $student = $stmtStudent->fetch();

    echo json_encode([
        'success' => true, 
        'message' => '✔️ Berhasil! ' . ($student['Nama_Mahasiswa'] ?? $idUser) . ' hadir.',
        'studentId' => $idUser,
        'studentName' => $student['Nama_Mahasiswa'] ?? '',
        'timeStr' => $timeStr
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '❌ Gagal: ' . $e->getMessage()]);
}
?>
