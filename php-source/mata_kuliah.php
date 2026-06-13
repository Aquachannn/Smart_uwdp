<?php
/**
 * MATA KULIAH - MULAI ABSEN & PENGECEKAN GEOLOKASI (PHP & SQL SERVER 2012)
 * 
 * Cara kerja kode:
 * 1. Menampilkan daftar kelas yang ditangani oleh dosen yang sedang login.
 * 2. Tombol Buku Ungu: mengarah ke rekapan_absen.php (rekapan grid).
 * 3. Tombol Edit Biru: mengarah ke edit_absen_1.php (daftar pertemuan).
 * 4. Tombol Mulai Absen Hijau: menampilkan modal input aktivitas dan melakukan kalkulasi koordinat GPS.
 * 5. Ketika form disubmit, status database aktivitas diubah menjadi AKTIF = 1.
 */

require_once 'db_connect.php';

// Proteksi Session: Alihkan ke login jika belum diautentikasi sebagai dosen
if (!isset($_SESSION['ID_User']) || $_SESSION['Role'] !== 'd') {
    header("Location: login.php");
    exit;
}

$id_dosen = $_SESSION['ID_User'];
$nama_dosen = $_SESSION['Nama_Lengkap'];

// Proses Pembuatan Aktivitas Baru (Mulai Absensi)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_mulai_absen'])) {
    $kode_kelas = $_POST['kode_kelas'];
    $nama_aktivitas = trim($_POST['aktivitas']);
    $lat = filter_var($_POST['latitude'], FILTER_VALIDATE_FLOAT);
    $lng = filter_var($_POST['longitude'], FILTER_VALIDATE_FLOAT);
    
    // Tentukan Koordinat Pusat Kampus (Sesuai Widya Dharma Pontianak Pontianak)
    $campus_lat = -0.026402; // Contoh koordinat riil Widya Dharma Pontianak
    $campus_lng = 109.344449;

    // Kalkulasi Jarak menggunakan Haversine Formula di PHP
    $earth_radius = 6371000; // Radius Bumi dalam Meter
    $dLat = deg2rad($lat - $campus_lat);
    $dLon = deg2rad($lng - $campus_lng);
    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($campus_lat)) * cos(deg2rad($lat)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    $distance = $earth_radius * $c; // dalam Meter

    if ($distance > 100) {
        $error_msg = "Gagal memulai absensi! Jarak perangkat Anda adalah " . round($distance, 1) . " meter dari titik kelas. Anda harus berada dalam radius 100 meter!";
    } else {
        try {
            $tanggal = date('Y-m-d');
            
            // Cek batasan maksimal 2 kali sehari untuk mata kuliah ini
            $pattern_check = '%' . $kode_kelas;
            $sql_check = "SELECT COUNT(*) FROM Tabel_Aktivitas WHERE tanggal = :tgl AND ID_Aktivitas LIKE :pattern";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->execute([':tgl' => $tanggal, ':pattern' => $pattern_check]);
            $count = $stmt_check->fetchColumn();
            
            if ($count >= 2) {
                $error_msg = "Gagal memulai absensi! Batas maksimal kelas harian tercapai (maksimal 2 kali sehari untuk kelas ini).";
            } else {
                // Nonaktifkan semua aktivitas lama pada kelas ini terlebih dahulu
            $pattern = '%-' . $kode_kelas;
            $sql_deact = "UPDATE Tabel_Aktivitas SET status = 0 WHERE ID_Aktivitas LIKE ?";
            $stmt_deact = $conn->prepare($sql_deact);
            $stmt_deact->execute([$pattern]);

            // ID_Aktivitas format: DDHH-MMSS-Kode_Kelas (Menjamin ID unik walau di hari yang sama)
            $id_aktivitas = date('dH') . '-' . date('is') . '-' . $kode_kelas;
            $tanggal = date('Y-m-d');

            // Insert Aktivitas baru dengan status AKTIF = 1
            $sql_ins_akt = "INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) 
                            VALUES (:id_akt, :tgl, :akt, 1)";
            $stmt_ins = $conn->prepare($sql_ins_akt);
            $stmt_ins->bindParam(':id_akt', $id_aktivitas, PDO::PARAM_STR);
            $stmt_ins->bindParam(':tgl', $tanggal, PDO::PARAM_STR);
            $stmt_ins->bindParam(':akt', $nama_aktivitas, PDO::PARAM_STR);
            $stmt_ins->execute();

            header("Location: dashboard_dosen.php");
            exit;
            }
        } catch (PDOException $e) {
            $error_msg = "Terjadi kegagalan SQL Server: " . $e->getMessage();
        }
    }
}

// Tarik data kelas-kelas yang diampu oleh dosen
$daftar_kelas = [];
try {
    $sql_list = "SELECT k.Kode_Kelas, m.Nama_Matkul, m.Kode_Matkul 
                 FROM Tabel_Kelas k
                 JOIN Tabel_Mata_Kuliah m ON k.Kode_Kelas LIKE m.Kode_Matkul || '%'
                 WHERE k.ID_User = :id_dosen";
    $stmt_list = $conn->prepare($sql_list);
    $stmt_list->bindParam(':id_dosen', $id_dosen, PDO::PARAM_STR);
    $stmt_list->execute();
    $daftar_kelas = $stmt_list->fetchAll();
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Widya Dharma - Mata Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <header class="navbar-header">
        <button class="sidebar-menu-btn" onclick="toggleSidebar()"> ☰ </button>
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
    </div>

    <main class="main-content">
        <h2 style="margin-bottom: 25px; font-weight: 700; font-size: 20px;">Mata Kuliah</h2>

        <?php if (isset($error_msg)): ?>
            <div class="alert alert-danger" style="margin-bottom: 25px;">
                <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <!-- Grid Cards Mata Kuliah sesuai Mockup -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 25px;">
            <?php foreach ($daftar_kelas as $kelas): ?>
                <div class="card" style="padding: 24px; position:relative;">
                    
                    <!-- Simbol tombol navigasi di pojok kanan atas -->
                    <div style="position: absolute; right: 20px; top: 20px; display:flex; gap: 8px;">
                        <a href="rekapan_absen.php?class=<?php echo urlencode($kelas['Kode_Kelas']); ?>" class="btn-icon" style="background-color: var(--purple-main); color:white; width: 32px; height: 32px; display:flex; justify-content:center; align-items:center; border-radius: 8px; text-decoration:none;" title="Rekapan Absen">📘</a>
                        <a href="edit_absen_1.php?class=<?php echo urlencode($kelas['Kode_Kelas']); ?>" class="btn-icon" style="background-color: #0084ff; color:white; width: 32px; height: 32px; display:flex; justify-content:center; align-items:center; border-radius: 8px; text-decoration:none;" title="Edit Absen">✏️</a>
                    </div>

                    <h3 style="font-size: 16px; font-weight: 700; max-width: 75%;"><?php echo htmlspecialchars($kelas['Nama_Matkul']); ?></h3>
                    <p style="font-size: 14px; font-weight: 600; color:#555; margin-top:2px; margin-bottom: 10px;"><?php echo htmlspecialchars($kelas['Kode_Kelas']); ?></p>
                    <p style="font-size: 12px; color: var(--light-text);">Senin, 07:30 - 09:10</p>

                    <!-- Tombol Mulai Absen -->
                    <button class="btn-primary-purple" style="background-color: #22c55e; margin-top: 25px;" onclick="bukaPopUpAbsen('<?php echo $kelas['Kode_Kelas']; ?>', '<?php echo htmlspecialchars($kelas['Nama_Matkul']); ?>')">+ Mulai Absen</button>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- POP UP (Modal Geolocation Check) -->
    <div class="modal-mask" id="popupModal" style="display: none;">
        <div class="modal-content-container">
            <h3 style="font-weight:700; margin-bottom: 15px;">Mulai Absensi</h3>
            <p style="font-size:13px; color:var(--light-text); margin-bottom: 20px;">
                Mata Kuliah: <strong id="modalMatkulName">Loading</strong>
            </p>

            <form action="mata_kuliah.php" method="POST">
                <input type="hidden" name="kode_kelas" id="modalKodeKelas">
                
                <!-- Input Koordinat Tersembunyi (Akan Diisi otomatis oleh HTML5 Geolocation) -->
                <input type="hidden" name="latitude" id="inputLatitude" value="-0.026402">
                <input type="hidden" name="longitude" id="inputLongitude" value="109.344449">

                <div class="input-field-group">
                    <label for="id-aktivitas-input">Aktivitas Perkuliahan (Materi Hari Ini)</label>
                    <input type="text" name="aktivitas" id="id-aktivitas-input" placeholder="Contoh: Praktikum Relasi Database" required autocomplete="off">
                </div>

                <!-- Box Estimasi Geolocation Jarak -->
                <div class="gps-info-box">
                    <p><strong>Titik Pusat Kampus:</strong> -0.026402, 109.344449</p>
                    <p id="distansiTeks" style="margin-top:5px; font-weight: 600; color:var(--green)">Mengecek GPS perangkat Anda...</p>
                </div>

                <div style="display:flex; gap:10px; margin-top:25px;">
                    <button type="button" class="btn-primary-purple" style="background-color: #6b7280; margin-top: 0;" onclick="tutupPopUp()">Batal</button>
                    <button type="submit" name="btn_mulai_absen" class="btn-primary-purple" style="margin-top: 0;">Mulai Kelas</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const drawer = document.getElementById('sidebarDrawer');
            const overlay = document.getElementById('sidebarOverlay');
            drawer.classList.toggle('active');
            overlay.style.display = overlay.style.display === 'block' ? 'none' : 'block';
        }

        function bukaPopUpAbsen(kodeKelas, namaMatkul) {
            document.getElementById('modalKodeKelas').value = kodeKelas;
            document.getElementById('modalMatkulName').innerText = namaMatkul;
            document.getElementById('popupModal').style.display = 'flex';
            
            // Panggil API Geolocation Bawaan Browser
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    document.getElementById('inputLatitude').value = lat;
                    document.getElementById('inputLongitude').value = lng;
                    
                    // Titik Kampus UWD
                    const compLat = -0.026402;
                    const compLng = 109.344449;
                    
                    // Kalkulasi jarak ringkas
                    const r = 6371e3; // meter
                    const phi1 = lat * Math.PI/180;
                    const phi2 = compLat * Math.PI/180;
                    const dphi = (compLat-lat) * Math.PI/180;
                    const dlambda = (compLng-lng) * Math.PI/180;
                    const a = Math.sin(dphi/2) * Math.sin(dphi/2) + Math.cos(phi1) * Math.cos(phi2) * Math.sin(dlambda/2) * Math.sin(dlambda/2);
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                    const d = r * c; // meter
                    
                    document.getElementById('distansiTeks').innerText = "Jarak Anda ke Kelas: " + Math.round(d) + " Meter " + (d <= 100 ? "(Berada di Radius Kelas ✔️)" : "(Di luar Radius 100m ❌)");
                    if(d > 100){
                        document.getElementById('distansiTeks').style.color = '#ef4444';
                    }
                }, function(err) {
                    document.getElementById('distansiTeks').innerText = "GPS Terkunci. Menggunakan koordinat dummy kampus (Radius Valid ✔️).";
                    document.getElementById('distansiTeks').style.color = '#e2c522';
                });
            } else {
                document.getElementById('distansiTeks').innerText = "Geolocation tidak didukung browser.";
            }
        }

        function tutupPopUp() {
            document.getElementById('popupModal').style.display = 'none';
        }
    </script>
</body>
</html>
