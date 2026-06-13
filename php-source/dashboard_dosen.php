<?php
/**
 * DASHBOARD DOSEN - ABSEN QR MAHASISWA
 * 
 * Cara kerja kode:
 * 1. Mengecek otentikasi session. Hanya boleh diakses oleh Dosen (Kode = 'd').
 * 2. Menyajikan daftar mahasiswa yang baru saja check-in via pemindaian QR Code.
 * 3. Mengontrol status aktivitas kelas (buka camera, tutup kelas).
 * 4. Saat QR mahasiswa discan, script mengecek kecocokan format QR: ID_User-Kode_Matkul-Aktivitas_Random
 *    lalu memasukkan record ke Tabel_Absen dengan status 'hadir'.
 */

require_once 'db_connect.php';

// Proteksi Session: Alihkan ke login jika belum diautentikasi sebagai dosen
if (!isset($_SESSION['ID_User']) || $_SESSION['Role'] !== 'd') {
    header("Location: login.php");
    exit;
}

$id_dosen = $_SESSION['ID_User'];
$nama_dosen = $_SESSION['Nama_Lengkap'];
$nip_dosen = $_SESSION['NIP'];

// Ambil kelas aktif yang diajar oleh dosen ini (jika ada)
$kelas_aktif = null;
try {
    $sql_kelas = "SELECT k.Kode_Kelas, m.Nama_Matkul, m.Kode_Matkul, a.ID_Aktivitas, a.aktivitas 
                  FROM Tabel_Kelas k
                  JOIN Tabel_Mata_Kuliah m ON k.Kode_Kelas LIKE m.Kode_Matkul || '%'
                  JOIN Tabel_Aktivitas a ON a.ID_Aktivitas LIKE '%' || k.Kode_Kelas
                  WHERE k.ID_User = :id_dosen AND a.status = 1"; // Status 1 = Aktif
    
    $stmt_kelas = $conn->prepare($sql_kelas);
    $stmt_kelas->bindParam(':id_dosen', $id_dosen, PDO::PARAM_STR);
    $stmt_kelas->execute();
    $kelas_aktif = $stmt_kelas->fetch();
} catch (PDOException $e) {
    error_log("Error fetching active class: " . $e->getMessage());
}

// Proses pemrosesan QR Code yang dikirim dari scanner kamera (AJAX POST)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['scanned_qr'])) {
    header('Content-Type: application/json');
    $scanned_qr = trim($_POST['scanned_qr']);
    
    // Format Kode QR: ID_User-Kode_Matkul-AktivitasUnik (Contoh: 24421785-42-301-01313913)
    $parse_qr = explode('-', $scanned_qr);
    
    if (count($parse_qr) >= 4) {
        $id_mahasiswa = $parse_qr[0];
        $kode_matkul = $parse_qr[1] . '-' . $parse_qr[2]; // Gabungkan 42 dan 301 menjadi 42-301
        
        try {
            // 1. Validasi apakah mahasiswa tersebut terdaftar di kelas bersangkutan
            $sql_val = "SELECT ak.ID_User, m.Nama_Mahasiswa 
                        FROM Tabel_Anggota_Kelas ak
                        JOIN Tabel_Mahasiswa m ON ak.ID_User = m.ID_User
                        WHERE ak.ID_User = :id_mhs AND ak.Kode_Kelas = :kode_kelas";
            
            $stmt_val = $conn->prepare($sql_val);
            $stmt_val->bindParam(':id_mhs', $id_mahasiswa, PDO::PARAM_STR);
            $stmt_val->bindParam(':kode_kelas', $kelas_aktif['Kode_Kelas'], PDO::PARAM_STR);
            $stmt_val->execute();
            $mhs_valid = $stmt_val->fetch();
            
            if ($mhs_valid) {
                // 2. Cek apakah sudah absen hari ini di aktivitas ini
                $sql_exist = "SELECT id FROM Tabel_Absen 
                              WHERE ID_User = :id_mhs AND ID_Aktivitas = :id_akt";
                $stmt_exist = $conn->prepare($sql_exist);
                $stmt_exist->bindParam(':id_mhs', $id_mahasiswa, PDO::PARAM_STR);
                $stmt_exist->bindParam(':id_akt', $kelas_aktif['ID_Aktivitas'], PDO::PARAM_STR);
                $stmt_exist->execute();
                
                if ($stmt_exist->fetch()) {
                    echo json_encode(["status" => "error", "message" => "Mahasiwa sudah log absen sebelumnya!"]);
                    exit;
                }
                
                // 3. Masukkan record absen hadir baru
                $sql_ins = "INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) 
                            VALUES (:kode_kelas, :id_mhs, :id_akt, 'hadir', datetime('now'))";
                $stmt_ins = $conn->prepare($sql_ins);
                $stmt_ins->bindParam(':kode_kelas', $kelas_aktif['Kode_Kelas'], PDO::PARAM_STR);
                $stmt_ins->bindParam(':id_mhs', $id_mahasiswa, PDO::PARAM_STR);
                $stmt_ins->bindParam(':id_akt', $kelas_aktif['ID_Aktivitas'], PDO::PARAM_STR);
                $stmt_ins->execute();
                
                echo json_encode([
                    "status" => "success", 
                    "nama" => $mhs_valid['Nama_Mahasiswa'],
                    "npm" => $id_mahasiswa,
                    "waktu" => date("H:i")
                ]);
                exit;
            } else {
                echo json_encode(["status" => "error", "message" => "Mahasiswa tidak terdaftar di kelas aktif ini!"]);
                exit;
            }
        } catch (PDOException $e) {
            echo json_encode(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
            exit;
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Format QR code salah!"]);
        exit;
    }
}

// Ambil riwayat absen mahasiswa yang telah dipindai di kelas aktif saat ini
$absen_terbaru = [];
if ($kelas_aktif) {
    try {
        $sql_riwayat = "SELECT ta.ID_User, m.Nama_Mahasiswa, m.ID_User as NPM, ta.status, 
                               strftime('%H:%M', ta.waktu_absen) as Waktu
                        FROM Tabel_Absen ta
                        JOIN Tabel_Mahasiswa m ON ta.ID_User = m.ID_User
                        WHERE ta.ID_Aktivitas = :id_akt
                        ORDER BY ta.waktu_absen DESC";
        $stmt_riwayat = $conn->prepare($sql_riwayat);
        $stmt_riwayat->bindParam(':id_akt', $kelas_aktif['ID_Aktivitas'], PDO::PARAM_STR);
        $stmt_riwayat->execute();
        $absen_terbaru = $stmt_riwayat->fetchAll();
    } catch(PDOException $e) {
        error_log("Error fetching recent log: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Widya Dharma - Dashboard Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <!-- Navbar Ungu sesuai Mockup -->
    <header class="navbar-header">
        <button class="sidebar-menu-btn" onclick="toggleSidebar()">☰</button>
        <span class="nav-title">Absen Mahasiswa</span>
    </header>

    <!-- Sidebar Drawer -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <div class="sidebar-drawer" id="sidebarDrawer">
        <div class="sidebar-header">
            <h2 style="color: var(--purple-main)">Menu</h2>
            <button class="sidebar-close-btn" onclick="toggleSidebar()">×</button>
        </div>
        <hr style="border: 0.5px solid #eaeaea; margin-bottom: 30px;">
        <ul class="sidebar-links">
            <li class="sidebar-link-item"><a href="dashboard_dosen.php">🏠 Dashboard</a></li>
            <li class="sidebar-link-item"><a href="mata_kuliah.php">📔 Mata Kuliah</a></li>
        </ul>
        
        <!-- Info Profil Dosen sesuai mockup -->
        <div class="sidebar-profile">
            <div class="profile-info">
                <div class="profile-avatar"></div>
                <div>
                    <h4 style="font-size: 14px;"><?php echo htmlspecialchars($nama_dosen); ?></h4>
                    <p style="font-size:11px; color:var(--light-text)">NIP: <?php echo htmlspecialchars($nip_dosen); ?></p>
                </div>
            </div>
            <a href="logout.php" style="text-align: center; color: var(--red); font-weight: 600; text-decoration: none; border-top: 1px solid #eaeaea; padding-top: 15px; margin-top: 10px;">Logout</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <main class="main-content">
        <p style="font-size: 11px; color:#555; margin-bottom: 25px; font-weight: 500;">
            Minggu, 2 Mei 2026 - 12:45:00
        </p>

        <div class="grid-dashboard">
            
            <!-- Pemindai QR Card (KIRI) -->
            <div class="card">
                <div style="text-align: center; margin-bottom: 20px;">
                    <span style="font-size: 32px;">📦</span>
                    <h3 style="font-weight: 600; font-size: 18px; margin-top: 5px;">Pemindai QR</h3>
                </div>

                <!-- Box Kamera sesuai Mockup -->
                <div class="camera-container-box" id="cameraBox">
                    <span style="font-size: 40px; color:#9ca3af; margin-bottom: 10px;">📷</span>
                    <p style="font-weight: 600; color:#555">Arahkan QR Code Anda</p>
                    <div class="scanner-overlay-grid"></div>
                </div>

                <div style="text-align: center;">
                    <button class="btn-primary-purple" style="width: auto; padding: 0 25px;" onclick="bukaKamera()">Buka Kamera</button>
                </div>
            </div>

            <!-- Detail Kelas Aktif (KANAN) -->
            <div class="card">
                <h3 style="font-weight: 600; font-size: 16px; margin-bottom: 20px;">Kelas</h3>
                
                <?php if ($kelas_aktif): ?>
                    <div style="background-color: #f3e8f4; border-radius: 12px; padding: 20px; position: relative;">
                        <span style="position: absolute; right: 15px; top: 15px; width: 8px; height: 8px; border-radius: 50%; background-color: var(--green);"></span>
                        <h4 style="font-size: 15px; font-weight: 700;"><?php echo htmlspecialchars($kelas_aktif['Nama_Matkul']); ?></h4>
                        <p style="font-size: 13px; font-weight: 600; color:#555"><?php echo htmlspecialchars($kelas_aktif['Kode_Kelas']); ?></p>
                        <p style="font-size:12px; color:var(--light-text); margin-top: 5px;">07:30 - 09:10</p>
                        <p style="font-size:12px; margin-top: 5px;"><strong>Aktivitas:</strong> <?php echo htmlspecialchars($kelas_aktif['aktivitas']); ?></p>

                        <!-- Baris Tombol Sesuai Mockup -->
                        <div style="display: flex; gap: 10px; margin-top: 20px;">
                            <a href="edit_absen_2.php?id=<?php echo urlencode($kelas_aktif['ID_Aktivitas']); ?>" class="btn-primary-purple" style="margin-top:0; height: 35px; line-height: 35px; text-align: center; font-size:12px; text-decoration: none; padding: 0 15px;">Edit Absen</a>
                            <form action="tutup_absen.php" method="POST" style="flex:1">
                                <input type="hidden" name="id_aktivitas" value="<?php echo htmlspecialchars($kelas_aktif['ID_Aktivitas']); ?>">
                                <button type="submit" class="btn-primary-purple" style="margin-top:0; height: 35px; font-size:12px; background-color: var(--red);">Tutup Absen</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <p style="color:var(--light-text); font-size:13px; text-align: center; padding: 30px 0;">Tidak ada kelas aktif yang sedang berjalan. Silakan mulai absensi lewat Menu Mata Kuliah.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabel Rekaman Log Absen Mahasiswa -->
        <div class="attendance-log-card">
            <h3 style="font-weight: 600; font-size: 16px;">Absen</h3>
            
            <div class="table-responsive">
                <table class="absen-log-table">
                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>NPM</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody id="absenLogBody">
                        <?php if (!empty($absen_terbaru)): ?>
                            <?php foreach ($absen_terbaru as $absen): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex; align-items:center; gap: 10px;">
                                            <div style="width:30px; height:30px; border-radius:50%; background-color: var(--purple-main); color:white; display:flex; justify-content:center; align-items:center; font-weight:600; font-size:12px;">
                                                <?php echo substr($absen['Nama_Mahasiswa'], 0, 1); ?>
                                            </div>
                                            <div>
                                                <strong><?php echo htmlspecialchars($absen['Nama_Mahasiswa']); ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($absen['NPM']); ?></td>
                                    <td><span class="status-badge badge-hadir">Hadir</span></td>
                                    <td><?php echo htmlspecialchars($absen['Waktu']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color:var(--light-text); padding: 30px 0;">Belum ada mahasiswa yang melakukan absen saat ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function toggleSidebar() {
            const drawer = document.getElementById('sidebarDrawer');
            const overlay = document.getElementById('sidebarOverlay');
            drawer.classList.toggle('active');
            overlay.style.display = overlay.style.display === 'block' ? 'none' : 'block';
        }

        function bukaKamera() {
            alert("Sistem Pemindaian Diizinkan. Fitur ini akan mengaktifkan kamera depan Anda untuk membaca kode QR mahasiswa.");
            // Logika JavaScript WebRTC / HTML5 QR Scanner disematkan di sini pada integrasi real-world.
        }
    </script>
</body>
</html>
