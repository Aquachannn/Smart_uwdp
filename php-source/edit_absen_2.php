<?php
/**
 * EDIT ABSENSI STAGE 2 (PHP & SQL SERVER 2012)
 * 
 * Cara kerja kode:
 * 1. Menerima ID_Aktivitas lewat GET parameter 'id'.
 * 2. Mengambil detail nama mata kuliah dan kode kelas dari ID_Aktivitas.
 * 3. Menghandle request POST untuk mengubah status absen mahasiswa:
 *    Mengirimkan UPDATE query ke Tabel_Absen berdasarkan ID_User (mahasiswa) & ID_Aktivitas.
 * 4. Menampilkan daftar siswa, NPM, tanggal check-in, lencana status saat ini (H, S, I, A)
 *    dan tombol edit untuk mengubah status kehadiran.
 */

require_once 'db_connect.php';

// Proteksi Session:
if (!isset($_SESSION['ID_User']) || $_SESSION['Role'] !== 'd') {
    header("Location: login.php");
    exit;
}

$id_aktivitas = isset($_GET['id']) ? $_GET['id'] : '';

// Ekstrak kode kelas dari ID_Aktivitas (misal: 09-04-42-301-P-2024 -> 42-301-P-2024)
$parse_id = explode('-', $id_aktivitas);
$kode_kelas = "";
if (count($parse_id) >= 5) {
    // Gabungkan segmen kode kelas kembali
    $kode_kelas = $parse_id[2] . '-' . $parse_id[3] . '-' . $parse_id[4] . '-' . $parse_id[5];
}

// Proses AJAX/POST Update Status Absen Mahasiswa jika tombol ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $id_mahasiswa = $_POST['id_mahasiswa'];
    $status_baru = $_POST['status_baru']; // 'hadir', 'sakit', 'izin', 'alfa'

    try {
        // Cek dulu apakah baris absen mahasiswa ada untuk aktivitas ini
        $sql_check = "SELECT id FROM Tabel_Absen WHERE ID_User = :id_mhs AND ID_Aktivitas = :id_akt";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bindParam(':id_mhs', $id_mahasiswa, PDO::PARAM_STR);
        $stmt_check->bindParam(':id_akt', $id_aktivitas, PDO::PARAM_STR);
        $stmt_check->execute();
        
        if ($stmt_check->fetch()) {
            // Jika ada, lakukan UPDATE status
            $sql_upd = "UPDATE Tabel_Absen SET status = :status_baru 
                        WHERE ID_User = :id_mhs AND ID_Aktivitas = :id_akt";
            $stmt_upd = $conn->prepare($sql_upd);
            $stmt_upd->bindParam(':status_baru', $status_baru, PDO::PARAM_STR);
            $stmt_upd->bindParam(':id_mhs', $id_mahasiswa, PDO::PARAM_STR);
            $stmt_upd->bindParam(':id_akt', $id_aktivitas, PDO::PARAM_STR);
            $stmt_upd->execute();
        } else {
            // Jika belum ada record absen, INSERT record baru
            $sql_ins = "INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) 
                        VALUES (:kode_kelas, :id_mhs, :id_akt, :status_baru, datetime('now'))";
            $stmt_ins = $conn->prepare($sql_ins);
            $stmt_ins->bindParam(':kode_kelas', $kode_kelas, PDO::PARAM_STR);
            $stmt_ins->bindParam(':id_mhs', $id_mahasiswa, PDO::PARAM_STR);
            $stmt_ins->bindParam(':id_akt', $id_aktivitas, PDO::PARAM_STR);
            $stmt_ins->bindParam(':status_baru', $status_baru, PDO::PARAM_STR);
            $stmt_ins->execute();
        }
        
        $success_alert = "Status kehadiran berhasil diperbarui!";
    } catch (PDOException $e) {
        $error_log_err = "Gagal memperbarui status: " . $e->getMessage();
    }
}

// 1. Ambil detail kelas & nama matkul
$info_matkul = null;
try {
    $sql_matkul = "SELECT m.Nama_Matkul, k.Kode_Kelas 
                   FROM Tabel_Kelas k
                   JOIN Tabel_Mata_Kuliah m ON k.Kode_Kelas LIKE m.Kode_Matkul || '%'
                   WHERE k.Kode_Kelas = :kode_kelas";
    $stmt_m = $conn->prepare($sql_matkul);
    $stmt_m->bindParam(':kode_kelas', $kode_kelas, PDO::PARAM_STR);
    $stmt_m->execute();
    $info_matkul = $stmt_m->fetch();
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
}

// 2. Ambil semua mahasiswa terdaftar dan gabungkan dengan status absen di tabel absen
$absen_mahasiswa = [];
try {
    $sql_get_abs = "SELECT m.ID_User, m.Nama_Mahasiswa, ta.status, 
                           strftime('%H:%M', ta.waktu_absen) as JamAbsen,
                           ta.waktu_absen
                    FROM Tabel_Anggota_Kelas ak
                    JOIN Tabel_Mahasiswa m ON ak.ID_User = m.ID_User
                    LEFT JOIN Tabel_Absen ta ON m.ID_User = ta.ID_User AND ta.ID_Aktivitas = :id_akt
                    WHERE ak.Kode_Kelas = :kode_kelas
                    ORDER BY m.Nama_Mahasiswa ASC";
                    
    $stmt_abs = $conn->prepare($sql_get_abs);
    $stmt_abs->bindParam(':id_akt', $id_aktivitas, PDO::PARAM_STR);
    $stmt_abs->bindParam(':kode_kelas', $kode_kelas, PDO::PARAM_STR);
    $stmt_abs->execute();
    $absen_mahasiswa = $stmt_abs->fetchAll();
} catch (PDOException $e) {
    error_log("Error loading attendance: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Widya Dharma - Edit Absen Tahap 2</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Desain dropdown editor popover mengambang */
        .popover-menu {
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: 8px;
            padding: 10px;
            z-index: 1000;
            display: none;
            flex-direction: column;
            gap: 5px;
        }
        .popover-btn {
            padding: 6px 12px;
            font-size: 13px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            text-align: left;
        }
    </style>
</head>
<body>

    <header class="navbar-header">
        <button class="sidebar-menu-btn" onclick="history.back()"> ⬅️ </button>
        <span class="nav-title">Absen Mahasiswa</span>
    </header>

    <main class="main-content">
        
        <div class="card" style="margin-bottom: 25px;">
            <h2 style="font-size: 18px; font-weight: 700;"><?php echo htmlspecialchars($info_matkul['Nama_Matkul'] ?? 'Mata Kuliah'); ?></h2>
            <p style="font-size: 14px; font-weight: 600; color:#555;"><?php echo htmlspecialchars($kode_kelas); ?></p>
        </div>

        <?php if (isset($success_alert)): ?>
            <div class="alert alert-success"><?php echo $success_alert; ?></div>
        <?php endif; ?>
        <?php if (isset($error_log_err)): ?>
            <div class="alert alert-danger"><?php echo $error_log_err; ?></div>
        <?php endif; ?>

        <!-- Table Grid Edit Absen-2 sesuai mockup -->
        <div class="card" style="padding:0; border: 1px solid #ddd; border-radius:12px; overflow:hidden;">
            <div class="table-responsive">
                <table class="absen-log-table" style="margin-top:0;">
                    <thead>
                        <tr style="background-color: var(--purple-main); color:white;">
                            <th style="color: white; padding-left: 15px; font-weight: 700;">Nama Mahasiswa</th>
                            <th style="color: white; font-weight: 700;">NPM</th>
                            <th style="color: white; font-weight: 700;">Tanggal & Waktu</th>
                            <th style="color: white; font-weight: 700; text-align: center;">Status</th>
                            <th style="color: white; font-weight: 700; text-align: center; width: 120px;">Edit Absen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($absen_mahasiswa as $student): ?>
                            <?php 
                            $raw_status = $student['status'] ?? 'alfa'; // Tetapkan default alfa jika NULL
                            $first_letter = strtoupper(substr($raw_status, 0, 1));
                            
                            // Ambil warna lencana
                            $circle_class = "sc-alfa";
                            if ($raw_status === 'hadir') $circle_class = "sc-hadir";
                            elseif ($raw_status === 'sakit') $circle_class = "sc-sakit";
                            elseif ($raw_status === 'izin') $circle_class = "sc-izin";
                            ?>
                            <tr style="position: relative;">
                                <td style="padding-left: 15px; font-weight: 600;"><?php echo htmlspecialchars($student['Nama_Mahasiswa']); ?></td>
                                <td><?php echo htmlspecialchars($student['ID_User']); ?></td>
                                <td>
                                    <?php 
                                    $tgl = isset($student['waktu_absen']) ? date('d F Y', strtotime($student['waktu_absen'])) : 'Belum absen';
                                    $jam = $student['JamAbsen'] ?? '00:00';
                                    echo "$tgl, Pukul $jam";
                                    ?>
                                </td>
                                <td>
                                    <!-- Bulatan Circle Status H/S/I/A sesuai mockup -->
                                    <div style="display:flex; justify-content:center;">
                                        <span class="status-circle <?php echo $circle_class; ?>"><?php echo $first_letter; ?></span>
                                    </div>
                                </td>
                                <td style="text-align: center; position: relative;">
                                    
                                    <!-- Tombol edit biru ikon edit-square -->
                                    <button onclick="togglePopover(event, '<?php echo $student['ID_User']; ?>')" class="btn-icon" style="background-color: #0084ff; color:white; border:none; width: 34px; height: 34px; display:inline-flex; justify-content:center; align-items:center; border-radius: 8px; cursor:pointer;" title="Ubah Kehadiran">
                                        ✏️
                                    </button>

                                    <!-- Popover Menu Pilihan Edit (Hadir, Sakit, Izin, Alfa) -->
                                    <div class="popover-menu" id="popover-<?php echo $student['ID_User']; ?>">
                                        <form method="POST">
                                            <input type="hidden" name="id_mahasiswa" value="<?php echo $student['ID_User']; ?>">
                                            <input type="hidden" name="update_status" value="1">
                                            
                                            <button type="submit" name="status_baru" value="hadir" class="popover-btn" style="background: #dcfce7; color: #15803d; width:100%">🟢 Hadir</button>
                                            <button type="submit" name="status_baru" value="sakit" class="popover-btn" style="background: #fef9c3; color: #a16207; width:100%">🟡 Sakit</button>
                                            <button type="submit" name="status_baru" value="izin" class="popover-btn" style="background: #ffedd5; color: #c2410c; width:100%">🟠 Izin</button>
                                            <button type="submit" name="status_baru" value="alfa" class="popover-btn" style="background: #fee2e2; color: #b91c1c; width:100%">🔴 Alfa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // Membuka dropdown pemilihan status untuk baris mahasiswa terkait
        let activePopover = null;

        function togglePopover(event, id) {
            event.stopPropagation();
            const popover = document.getElementById('popover-' + id);
            
            if (activePopover && activePopover !== popover) {
                activePopover.style.display = 'none';
            }
            
            if (popover.style.display === 'flex') {
                popover.style.display = 'none';
                activePopover = null;
            } else {
                popover.style.display = 'flex';
                // Posisikan popover relatif terhadap tombol edit
                const rect = event.currentTarget.getBoundingClientRect();
                popover.style.top = '40px';
                popover.style.right = '0px';
                activePopover = popover;
            }
        }

        // Tutup popover jika user mengklik area lain mana saja di jendela
        document.addEventListener('click', function() {
            if (activePopover) {
                activePopover.style.display = 'none';
                activePopover = null;
            }
        });
    </script>
</body>
</html>
