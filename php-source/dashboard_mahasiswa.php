<?php
/**
 * DASHBOARD MAHASISWA - GENERATOR QR CODE ABSEN (PHP & SQL SERVER)
 * 
 * Cara kerja kode:
 * 1. Hanya dapat diakses oleh Mahasiswa (Kode = 'm').
 * 2. Mengambil profil lengkap mahasiswa dari Tabel_Mahasiswa.
 * 3. Mengambil kelas dan materi aktif yang sedang dibuka absennya oleh dosen (Tabel_Aktivitas status = 1).
 * 4. Saat tombol 'Generate' diklik, program membuat string QR unik berekstensi:
 *    Format: [ID_User]-[Kode_Matkul]-[Aktivitas_ID]-[RandomUnique]
 *    dan menyimpannya ke kolom Kode_QR di Tabel_Mahasiswa agar dosen dapat memverifikasinya saat pemindaian.
 */

require_once 'db_connect.php';

// Proteksi Session:
if (!isset($_SESSION['ID_User']) || $_SESSION['Role'] !== 'm') {
    header("Location: login.php");
    exit;
}

$id_mhs = $_SESSION['ID_User'];
$nama_mhs = $_SESSION['Nama_Lengkap'];
$fakultas = $_SESSION['Fakultas'];
$prodi = $_SESSION['Program_Studi'];

// Ambil foto profil mahasiswa
$foto_mhs = '';
try {
    $sql_foto = "SELECT foto FROM Tabel_Mahasiswa WHERE ID_User = :id_mhs";
    $stmt_foto = $conn->prepare($sql_foto);
    $stmt_foto->bindParam(':id_mhs', $id_mhs, PDO::PARAM_STR);
    $stmt_foto->execute();
    $foto_row = $stmt_foto->fetch();
    $foto_mhs = $foto_row ? $foto_row['foto'] : '';
} catch (PDOException $e) {
    error_log("Error loading photo: " . $e->getMessage());
}

// Ambil kelas aktif yang sedang membuka absensi (Dimulai oleh dosen)
$kelas_aktif = null;
try {
    $sql_akt = "SELECT k.Kode_Kelas, m.Nama_Matkul, m.Kode_Matkul, a.ID_Aktivitas 
                FROM Tabel_Anggota_Kelas ak
                JOIN Tabel_Kelas k ON ak.Kode_Kelas = k.Kode_Kelas
                JOIN Tabel_Mata_Kuliah m ON k.Kode_Kelas LIKE m.Kode_Matkul || '%'
                JOIN Tabel_Aktivitas a ON a.ID_Aktivitas LIKE '%' || k.Kode_Kelas
                WHERE ak.ID_User = :id_mhs AND a.status = 1"; // Status 1 = Sedang Buka Absen
                
    $stmt_akt = $conn->prepare($sql_akt);
    $stmt_akt->bindParam(':id_mhs', $id_mhs, PDO::PARAM_STR);
    $stmt_akt->execute();
    $kelas_aktif = $stmt_akt->fetch();
} catch (PDOException $e) {
    error_log("Error fetching student active classes: " . $e->getMessage());
}

// Proses pembuatan QR Absen jika tombol ditekan
$generated_qr = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_generate_qr']) && $kelas_aktif) {
    // Generate Random Unique Number 8 digit
    $random_number = mt_rand(10000000, 99999999);
    
    // Format: ID_User-Kode_Matkul-RandomUnique (Format: 24421785-42-301-01313913)
    $generated_qr = $id_mhs . "-" . $kelas_aktif['Kode_Matkul'] . "-" . $random_number;
    
    try {
        // Simpan Kode_QR ke profil mahasiswa tersebut
        $sql_save_qr = "UPDATE Tabel_Mahasiswa SET Kode_QR = :qr WHERE ID_User = :id_mhs";
        $stmt_save = $conn->prepare($sql_save_qr);
        $stmt_save->bindParam(':qr', $generated_qr, PDO::PARAM_STR);
        $stmt_save->bindParam(':id_mhs', $id_mhs, PDO::PARAM_STR);
        $stmt_save->execute();
        
        $success_msg = "QR Absen berhasil dibuat! Silakan arahkan ke pemindai Dosen.";
    } catch (PDOException $e) {
        $error_msg = "Gagal membuat QR: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Widya Dharma - Dashboard Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    
    <!-- Pustaka JS eksternal opsional untuk memproses string menjadi QR Code visual di sisi client -->
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.4.4/build/qrcode.min.js"></script>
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
            <li class="sidebar-link-item"><a href="dashboard_mahasiswa.php">🏠 Dashboard</a></li>
        </ul>
    </div>

    <main class="main-content">
        <p id="realtimeClock" style="font-size: 11px; color:#555; margin-bottom: 25px; font-weight: 500;">
            Memuat waktu...
        </p>

        <!-- Layout Grid Kiri-Kanan Sesuai Mockup -->
        <div class="grid-dashboard">
            
            <!-- Profil Mahasiswa (KIRI) -->
            <div class="card" style="display:flex; flex-direction:column; align-items:center;">
                <div style="text-align: center; margin-bottom: 25px; position:relative;">
                    <input type="file" id="fotoInput" accept="image/*" style="display:none;" onchange="uploadFoto(this)" />
                    <div style="width: 100px; height: 100px; border-radius: 50%; background-color:#eaeaea; margin: 0 auto; display:flex; justify-content:center; align-items:center; font-size:36px; color:#aaa; font-weight: 700; overflow:hidden; border: 4px solid var(--purple-light); box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        <?php if (!empty($foto_mhs)): ?>
                            <img src="<?php echo htmlspecialchars($foto_mhs); ?>" alt="Foto Profil" style="width:100%; height:100%; object-fit: cover;" />
                        <?php else: ?>
                            <?php echo strtoupper(substr($nama_mhs, 0, 1)); ?>
                        <?php endif; ?>
                    </div>
                    <button style="border:none; background:none; color: var(--purple-main); font-size:11px; font-weight:600; margin-top:10px; cursor:pointer; text-decoration: underline;" onclick="gantiFoto()">Edit Foto</button>
                    <div id="uploadStatusMsg" style="font-size:10px; margin-top:5px; font-weight:600;"></div>
                </div>

                <!-- Bio Table -->
                <div style="width:100%; margin-top:10px;">
                    <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom: 1px solid #f3f3f3; font-size:13px;">
                        <span><strong>Nama Mahasiswa</strong></span>
                        <span><?php echo htmlspecialchars($nama_mhs); ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom: 1px solid #f3f3f3; font-size:13px;">
                        <span><strong>Fakultas</strong></span>
                        <span><?php echo htmlspecialchars($fakultas); ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom: 1px solid #f3f3f3; font-size:13px;">
                        <span><strong>Program Studi</strong></span>
                        <span><?php echo htmlspecialchars($prodi); ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom: 1px solid #f3f3f3; font-size:13px;">
                        <span><strong>NPM</strong></span>
                        <span><?php echo htmlspecialchars($id_mhs); ?></span>
                    </div>
                </div>
            </div>

            <!-- Generate QR Absen (KANAN) -->
            <div class="card" style="display:flex; flex-direction:column; justify-content:flex-start;">
                <h3 style="font-weight: 600; font-size: 16px; margin-bottom: 20px;">Kelas</h3>
                
                <?php if ($kelas_aktif): ?>
                    <div style="background-color: #f3e8f4; border-radius: 12px; padding: 20px; text-align: left; position:relative; width: 100%;">
                        <span style="position: absolute; right: 15px; top: 15px; width: 8px; height: 8px; border-radius: 50%; background-color: var(--green);"></span>
                        <h4 style="font-size: 15px; font-weight: 700;"><?php echo htmlspecialchars($kelas_aktif['Nama_Matkul']); ?></h4>
                        <p style="font-size: 13px; font-weight: 600; color:#555"><?php echo htmlspecialchars($kelas_aktif['Kode_Kelas']); ?></p>
                        <p style="font-size: 12px; color: var(--light-text); margin-top:5px; margin-bottom: 20px;">07:30 - 09:10</p>

                        <form method="POST">
                            <button type="submit" name="btn_generate_qr" class="btn-primary-purple" style="height: 38px; font-size:13px; background-color: #0076f4; width: auto; padding: 0 25px; margin-top:0;">Generate QR</button>
                        </form>
                    </div>

                    <!-- Tempat Menggambar QR-Code Visual Jika Berhasil Dibuat -->
                    <?php if (!empty($generated_qr)): ?>
                        <div style="text-align:center; margin-top:30px;">
                            <canvas id="qrcodeCanvas" style="border: 4px solid var(--purple-main); border-radius: 8px;"></canvas>
                            <p style="font-family: monospace; font-size: 11px; color:#555; margin-top: 10px;">ID QR: <?php echo htmlspecialchars($generated_qr); ?></p>
                            <script>
                                // Gambar kode qr visual ke elemen canvas secara dinamis
                                QRCode.toCanvas(document.getElementById('qrcodeCanvas'), '<?php echo $generated_qr; ?>', { width: 160, margin: 2 }, function (error) {
                                    if (error) console.error(error);
                                });
                            </script>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div style="text-align: center; color:var(--light-text); padding: 40px 0;">
                        <span style="font-size: 40px;">📭</span>
                        <p style="font-size:13px; margin-top:10px;">Belum ada kelas aktif yang sedang membuka absensi hari ini.</p>
                    </div>
                <?php endif; ?>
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

        function gantiFoto() {
            document.getElementById('fotoInput').click();
        }

        async function uploadFoto(input) {
            const file = input.files[0];
            if (!file) return;

            const statusMsg = document.getElementById('uploadStatusMsg');
            statusMsg.style.color = '#7e198a';
            statusMsg.textContent = '⏳ Sedang mengunggah...';

            const formData = new FormData();
            formData.append('foto', file);
            formData.append('idUser', '<?php echo $id_mhs; ?>');

            try {
                const res = await fetch('upload_profile_pic.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    statusMsg.style.color = '#22c55e';
                    statusMsg.textContent = '✔️ Berhasil diunggah!';
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    statusMsg.style.color = '#ef4444';
                    statusMsg.textContent = '❌ Gagal: ' + data.message;
                }
            } catch (err) {
                statusMsg.style.color = '#ef4444';
                statusMsg.textContent = '❌ Kesalahan jaringan.';
            }
        }

        function updateClock() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            const dayName = days[now.getDay()];
            const date = now.getDate();
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();
            
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            const timeString = `${dayName}, ${date} ${monthName} ${year} - ${hours}:${minutes}:${seconds}`;
            const clockEl = document.getElementById('realtimeClock');
            if(clockEl) clockEl.textContent = timeString;
        }
        
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>
