<?php
/**
 * REKAPAN ABSENSI - GRID MATRIX (PHP & SQL SERVER 2012)
 * 
 * Cara kerja kode:
 * 1. Mengambil parameter 'class' dari request GET (Kode_Kelas).
 * 2. Mengambil semua daftar tanggal aktivitas kelas (pertemuan) dari Tabel_Aktivitas.
 * 3. Menghubungkan daftar Mahasiswa terdaftar di kelas dengan histori absen masing-masing per tanggal.
 * 4. Menyajikan layout tabel matriks yang persis seperti desain mockup.
 * 5. Menyediakan tombol ekspor PDF yang didukung oleh print CSS opsional atau cetak instan.
 */

require_once 'db_connect.php';

// Proteksi Session:
if (!isset($_SESSION['ID_User']) || $_SESSION['Role'] !== 'd') {
    header("Location: login.php");
    exit;
}

$kode_kelas = isset($_GET['class']) ? $_GET['class'] : '';

// 1. Ambil detail info kelas and matkul
$info_kelas = null;
try {
    $sql_info = "SELECT k.Kode_Kelas, m.Nama_Matkul, m.SKS 
                 FROM Tabel_Kelas k
                 JOIN Tabel_Mata_Kuliah m ON k.Kode_Kelas LIKE m.Kode_Matkul || '%'
                 WHERE k.Kode_Kelas = :kode_kelas";
    $stmt_info = $conn->prepare($sql_info);
    $stmt_info->bindParam(':kode_kelas', $kode_kelas, PDO::PARAM_STR);
    $stmt_info->execute();
    $info_kelas = $stmt_info->fetch();
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
}

if (!$info_kelas) {
    echo "Kelas tidak valid!";
    exit;
}

// 2. Ambil semua aktivitas (tanggal pertemuan) sebagai kolom matriks
$daftar_aktivitas = [];
try {
    $pattern = '%-' . $kode_kelas;
    $sql_akt = "SELECT DISTINCT ID_Aktivitas, tanggal 
                FROM Tabel_Aktivitas 
                WHERE ID_Aktivitas LIKE ?
                ORDER BY tanggal ASC";
    $stmt_akt = $conn->prepare($sql_akt);
    $stmt_akt->execute([$pattern]);
    $daftar_aktivitas = $stmt_akt->fetchAll();
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
}

// 3. Ambil semua anggota mahasiswa di kelas ini
$daftar_mhs = [];
try {
    $sql_mhs = "SELECT m.ID_User, m.Nama_Mahasiswa 
                FROM Tabel_Anggota_Kelas ak
                JOIN Tabel_Mahasiswa m ON ak.ID_User = m.ID_User
                WHERE ak.Kode_Kelas = :kode_kelas
                ORDER BY m.Nama_Mahasiswa ASC";
    $stmt_mhs = $conn->prepare($sql_mhs);
    $stmt_mhs->bindParam(':kode_kelas', $kode_kelas, PDO::PARAM_STR);
    $stmt_mhs->execute();
    $daftar_mhs = $stmt_mhs->fetchAll();
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
}

// 4. Ambil semua data absensi untuk dipetakan ke matriks array PHP
$absen_map = [];
try {
    $sql_absen = "SELECT ID_User, ID_Aktivitas, status FROM Tabel_Absen WHERE Kode_Kelas = :kode_kelas";
    $stmt_absen = $conn->prepare($sql_absen);
    $stmt_absen->bindParam(':kode_kelas', $kode_kelas, PDO::PARAM_STR);
    $stmt_absen->execute();
    $raw_absen = $stmt_absen->fetchAll();
    
    foreach ($raw_absen as $row) {
        $absen_map[$row['ID_User']][$row['ID_Aktivitas']] = $row['status'];
    }
} catch (PDOException $e) {
    error_log("Error loading attendance map: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Widya Dharma - Rekapan Absen</title>
    <link rel="stylesheet" href="style.css">
    
    <!-- CSS khusus cetak print PDF agar tabel rapi saat diunduh -->
    <style>
        @media print {
            body { background: white; color: black; }
            .navbar-header, .no-print, .sidebar-drawer { display: none !important; }
            .main-content { margin-top: 0; padding: 0; }
            .card { box-shadow: none; border: none; padding: 0; }
        }
    </style>
</head>
<body>

    <header class="navbar-header no-print">
        <button class="sidebar-menu-btn" onclick="history.back()"> ⬅️ </button>
        <span class="nav-title">Absen Mahasiswa</span>
    </header>

    <main class="main-content">
        
        <div class="card" style="margin-bottom: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h2 style="font-size: 20px; font-weight: 700;">Rekapan Absen</h2>
                    <p style="font-size: 14px; font-weight: 600; color: var(--purple-main)">
                        <?php echo htmlspecialchars($info_kelas['Nama_Matkul']); ?> - Kelas <?php echo htmlspecialchars($info_kelas['Kode_Kelas']); ?>
                    </p>
                </div>
                
                <!-- Tombol Cetak PDF biru berlogo PDF sesuai mockup -->
                <button onclick="exportToPdf()" class="btn-primary-purple no-print" style="background-color: #0076f4; width: auto; padding: 0 20px; display: flex; align-items: center; gap: 8px;">
                    <span>📄</span> Export PDF
                </button>
            </div>

            <!-- Matriks Table Grid Absen -->
            <div class="table-responsive" style="border: 2px solid #0084ff; border-radius: 8px; overflow: hidden;">
                <table class="matrix-grid-table">
                    <thead>
                        <tr>
                            <th class="name-column">Nama Mahasiswa</th>
                            <th style="font-size: 11px;">Total</th>
                            
                            <!-- Header Tanggal dinamis dari database -->
                            <?php foreach ($daftar_aktivitas as $akt): ?>
                                <th style="font-size: 11px;">
                                    <?php echo date('d/m', strtotime($akt['tanggal'])); ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar_mhs as $mhs): ?>
                            <?php 
                            // Hitung total kehadiran mahasiswa tersebut
                            $total_hadir = 0;
                            $total_pertemuan = count($daftar_aktivitas);
                            foreach ($daftar_aktivitas as $akt) {
                                $status = isset($absen_map[$mhs['ID_User']][$akt['ID_Aktivitas']]) ? $absen_map[$mhs['ID_User']][$akt['ID_Aktivitas']] : '';
                                if ($status === 'hadir') $total_hadir++;
                            }

                            $tidak_masuk = $total_pertemuan - $total_hadir;
                            $sks = intval($info_kelas['SKS']);
                            $style_warning = '';
                            if ($sks === 4) {
                                if ($tidak_masuk >= 7) {
                                    $style_warning = 'background-color: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; padding: 2px 8px; border-radius: 12px; font-weight: 800;';
                                } elseif ($tidak_masuk === 5 || $tidak_masuk === 6) {
                                    $style_warning = 'background-color: #ffedd5; color: #c2410c; border: 1px solid #fcd34d; padding: 2px 8px; border-radius: 12px; font-weight: 800;';
                                }
                            }
                            ?>
                            <tr>
                                <td class="name-column" style="font-weight: 600; text-align: left; padding-left: 15px;">
                                    <?php echo htmlspecialchars($mhs['Nama_Mahasiswa']); ?>
                                </td>
                                <td style="font-weight: bold; font-size: 12px; color: #555;">
                                    <?php if (!empty($style_warning)): ?>
                                        <span style="<?php echo $style_warning; ?>"><?php echo $total_hadir; ?> / <?php echo $total_pertemuan; ?></span>
                                    <?php else: ?>
                                        <?php echo $total_hadir; ?> / <?php echo $total_pertemuan; ?>
                                    <?php endif; ?>
                                </td>

                                <!-- Render sel status H / S / I / A -->
                                <?php foreach ($daftar_aktivitas as $akt): ?>
                                    <?php
                                    $status = isset($absen_map[$mhs['ID_User']][$akt['ID_Aktivitas']]) ? $absen_map[$mhs['ID_User']][$akt['ID_Aktivitas']] : 'alfa'; // Default alfa jika tidak ada record
                                    
                                    // Tampilkan visualisasi huruf & warna sel berdasarkan status
                                    $karakter = 'A';
                                    $css_class = 'sc-alfa';
                                    
                                    if ($status === 'hadir') { $karakter = 'H'; $css_class = 'sc-hadir'; }
                                    elseif ($status === 'sakit') { $karakter = 'S'; $css_class = 'sc-sakit'; }
                                    elseif ($status === 'izin') { $karakter = 'I'; $css_class = 'sc-izin'; }
                                    ?>
                                    <td>
                                        <div style="display:flex; justify-content:center;">
                                            <span class="status-circle <?php echo $css_class; ?>"><?php echo $karakter; ?></span>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // Memicu pencetakan browser yang bisa langsung disimpan sebagai format PDF berkualitas tinggi
        function exportToPdf() {
            window.print();
        }
    </script>
</body>
</html>
