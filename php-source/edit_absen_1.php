<?php
/**
 * EDIT ABSENSI STAGE 1 (PHP & SQL SERVER 2012)
 * 
 * Cara kerja kode:
 * 1. Menerima Kode_Kelas lewat GET parameter 'class'.
 * 2. Mengambil profil dosen pengampu, nama matkul, dan total sks dari database.
 * 3. Menampilkan rentang daftar pertemuan/aktivitas kelas yang sudah berlalu.
 * 4. Menyediakan tombol edit biru disamping setiap baris yang mengarahkan ke edit_absen_2.php sesuai tanggal hari itu.
 */

require_once 'db_connect.php';

// Proteksi Session:
if (!isset($_SESSION['ID_User']) || $_SESSION['Role'] !== 'd') {
    header("Location: login.php");
    exit;
}

$kode_kelas = isset($_GET['class']) ? $_GET['class'] : '';

// Validasi parameter class
if (empty($kode_kelas)) {
    echo "Parameter kelas tidak disediakan.";
    exit;
}

// Pastikan koneksi database tersedia
if (!isset($conn)) {
    echo "Koneksi database tidak tersedia. Hubungi administrator.";
    exit;
}

// 1. Ambil meta data kelas & matkul + nama dosen pengampu
$meta_kelas = null;
try {
    $sql_meta = "SELECT k.Kode_Kelas, m.Nama_Matkul, m.SKS, d.Nama_Dosen
                 FROM Tabel_Kelas k
                 JOIN Tabel_Mata_Kuliah m ON k.Kode_Kelas LIKE m.Kode_Matkul || '%'
                 JOIN Tabel_Dosen d ON k.ID_User = d.ID_User
                 WHERE k.Kode_Kelas = :kode_kelas";
    $stmt_meta = $conn->prepare($sql_meta);
    $stmt_meta->bindParam(':kode_kelas', $kode_kelas, PDO::PARAM_STR);
    $stmt_meta->execute();
    $meta_kelas = $stmt_meta->fetch();
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
}

if (!$meta_kelas) {
    echo "Kelas tidak ditemukan!";
    exit;
}

// 2. Ambil list daftar aktivitas pertemuan yang sudah dibuat
$daftar_pertemuan = [];
try {
    // Bangun pola LIKE di PHP untuk menghindari masalah concatenation driver
    $pattern = "%-" . $kode_kelas;
    $sql_meet = "SELECT ID_Aktivitas, tanggal, aktivitas
                 FROM Tabel_Aktivitas
                 WHERE ID_Aktivitas LIKE ?
                 ORDER BY tanggal ASC";
    $stmt_meet = $conn->prepare($sql_meet);
    $stmt_meet->execute([$pattern]);
    $daftar_pertemuan = $stmt_meet->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching meetings: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Widya Dharma - Edit Absen Tahap 1</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .meta-term-box {
            background-color: var(--white);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .meta-item {
            display: flex;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .meta-label {
            width: 150px;
            font-weight: 600;
        }
        .meta-val {
            color: #333;
        }
    </style>
</head>
<body>

    <header class="navbar-header">
        <button class="sidebar-menu-btn" onclick="history.back()"> ⬅️ </button>
        <span class="nav-title">Absen Mahasiswa</span>
    </header>

    <main class="main-content">
        
        <!-- Informasi Meta Kuliah sesuai mockup "Edit Absen-1" -->
        <div class="card meta-term-box">
            <div class="meta-item">
                <span class="meta-label">Dosen Pengampu</span>
                <span class="meta-separator">: </span>
                <span class="meta-val" style="padding-left: 10px; font-weight: 700;"><?php echo htmlspecialchars($meta_kelas['Nama_Dosen']); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Mata Kuliah</span>
                <span class="meta-separator">: </span>
                <span class="meta-val" style="padding-left: 10px; font-weight: 700;"><?php echo htmlspecialchars($meta_kelas['Nama_Matkul']); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">SKS</span>
                <span class="meta-separator">: </span>
                <span class="meta-val" style="padding-left: 10px; font-weight: 700;"><?php echo htmlspecialchars($meta_kelas['SKS']); ?> sks</span>
            </div>
        </div>

        <!-- Tabel Daftar Pertemuan Kelas -->
        <div class="card" style="border: 2px solid #0084ff; padding:0; border-radius: 12px; overflow:hidden;">
            <div class="table-responsive">
                <table class="absen-log-table" style="margin-top:0;">
                    <thead>
                        <tr style="background-color: var(--purple-main); color: white;">
                            <th style="color: white; padding-left: 20px; font-weight: 700;">Pertemuan</th>
                            <th style="color: white; font-weight: 700;">Tanggal & Waktu</th>
                            <th style="color: white; font-weight: 700;">Aktivitas</th>
                            <th style="color: white; text-align: center; font-weight: 700; width: 100px;">Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($daftar_pertemuan)): ?>
                            <?php $no = 1; foreach ($daftar_pertemuan as $meet): ?>
                                <tr>
                                    <td style="padding-left: 20px; font-weight: 500;"><?php echo $no++; ?></td>
                                    <td>
                                        <?php 
                                        // Format tanggal dan waktu dari kolom 'tanggal'
                                        $ts = strtotime($meet['tanggal']);
                                        $tgl_indo = date('d F Y', $ts);
                                        $waktu = date('H.i', $ts);
                                        echo $tgl_indo . ", Pukul " . $waktu; 
                                        ?>
                                    </td>
                                    <td style="color: var(--light-text); font-style: italic;">
                                        <?php echo !empty($meet['aktivitas']) ? htmlspecialchars($meet['aktivitas']) : 'Tidak ada catatan aktivitas'; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <div style="display:flex; justify-content:center; gap:8px;">
                                            <!-- Tombol Edit Biru mengarah ke formulir detail edit_absen_2.php -->
                                            <a href="edit_absen_2.php?id=<?php echo urlencode($meet['ID_Aktivitas']); ?>" class="btn-icon" style="background-color: #0084ff; color:white; width: 34px; height: 34px; display:inline-flex; justify-content:center; align-items:center; border-radius: 8px; text-decoration:none;" title="Edit Absensi Pertemuan Ini">
                                                ✏️
                                            </a>
                                            <!-- Tombol Hapus -->
                                            <form method="POST" action="delete_activity.php" style="margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertemuan ini beserta seluruh data absennya?');">
                                                <input type="hidden" name="id_aktivitas" value="<?php echo htmlspecialchars($meet['ID_Aktivitas']); ?>">
                                                <input type="hidden" name="redirect" value="edit_absen_1.php?class=<?php echo urlencode($kode_kelas); ?>">
                                                <button type="submit" class="btn-icon" style="background-color: #ef4444; color:white; border:none; width: 34px; height: 34px; display:inline-flex; justify-content:center; align-items:center; border-radius: 8px; cursor:pointer;" title="Hapus Pertemuan">
                                                    ❌
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color:var(--light-text); padding: 30px 0;">Belum ada riwayat aktivitas kuliah untuk mata kuliah ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
