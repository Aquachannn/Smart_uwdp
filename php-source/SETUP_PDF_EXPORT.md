# 📋 PANDUAN SETUP PDF EXPORT DENGAN DOMPDF

## 📝 RINGKASAN PERUBAHAN

Sistem absensi telah diupgrade dari `window.print()` (browser print) menjadi **Dompdf** - solusi profesional server-side untuk generate PDF.

### ✨ Keuntungan Solusi Baru:
- ✅ **Langsung Download** - File PDF otomatis download tanpa dialog print
- ✅ **Konsisten** - Output PDF sama di semua device & browser
- ✅ **Page Break Otomatis** - Tabel panjang terbagi rapi ke multiple halaman
- ✅ **Filename Dinamis** - Otomatis: `rekapan_absen_TI22A_2026-05-31_14-30-45.pdf`
- ✅ **Profesional** - Header dengan judul, info kelas, legend status
- ✅ **Security** - Proses di server PHP, bukan client-side

---

## 🔧 LANGKAH SETUP (3 STEP MUDAH)

### STEP 1: Install Composer (Jika Belum Ada)

**Di Windows:**
```bash
# Download & Install dari:
https://getcomposer.org/download/

# Atau gunakan Chocolatey:
choco install composer

# Verifikasi instalasi:
composer --version
```

**Atau jika pakai XAMPP/Laragon:**
- Composer sudah included, langsung ke STEP 2

---

### STEP 2: Install Dompdf Library

Buka **Command Prompt / Terminal** di root folder project:

```bash
cd "c:\Sistem Absen Mahasisw Berbasis Kode QR\SMART"

# Install dependencies
composer install
```

**Output yang diharapkan:**
```
Installing dependencies from lock file
Loading composer repositories with package-source
Installing dompdf/dompdf (v2.0.x)
...
✓ Installation completed successfully
```

**Verifikasi:** 
- Akan tercipta folder `vendor/` di root project
- Cek: `vendor/dompdf/dompdf/` harus ada

---

### STEP 3: Pastikan File-File Ada

Setelah update, verifikasi struktur folder:

```
SMART/
├── php-source/
│   ├── rekapan_absen.php           ✅ (sudah updated)
│   ├── export_rekapan_pdf.php      ✅ (file baru)
│   ├── db_connect.php              ✅ (sudah ada)
│   └── style.css                   ✅ (sudah ada)
├── vendor/                          ✅ (hasil composer install)
│   └── dompdf/dompdf/
│       ├── src/
│       ├── lib/
│       └── ...
├── composer.json                    ✅ (file baru)
└── composer.lock                    ✅ (otomatis created)
```

---

## 🎯 CARA PENGGUNAAN

### Dari User Perspective:

1. **Buka halaman Rekapan Absensi**
   - http://localhost/SMART/php-source/rekapan_absen.php?class=TI22A

2. **Lihat tabel absensi mahasiswa**
   - Kolom: Nama Mahasiswa | Total | Tanggal Pertemuan1 | Tanggal Pertemuan2 | ...
   - Warna status: H (Hijau) | S (Kuning) | I (Biru) | A (Merah)

3. **Klik tombol "📄 Export PDF"**
   - Loading: "⏳ Generating PDF..."
   - Browser otomatis download file PDF
   - Filename: `rekapan_absen_TI22A_2026-05-31_14-30-45.pdf`

4. **PDF sudah di folder Downloads**
   - Buka dengan Adobe Reader atau browser
   - Tabel rapi, bisa print atau save ulang

---

## 📄 FILE YANG DIUBAH & DIBUAT

### ✅ File yang DIUBAH:

#### [php-source/rekapan_absen.php](./rekapan_absen.php)

**Perubahan:**
1. **Hapus CSS @media print** - Tidak perlu lagi karena tidak pakai window.print()
   ```php
   <!-- DIHAPUS -->
   <style>
       @media print {
           body { background: white; color: black; }
           ...
       }
   </style>
   ```

2. **Update fungsi JavaScript exportToPdf()**
   ```javascript
   // SEBELUM (dihapus):
   function exportToPdf() {
       window.print();
   }

   // SESUDAH (baru):
   function exportToPdf() {
       const urlParams = new URLSearchParams(window.location.search);
       const kodeKelas = urlParams.get('class');
       
       if (!kodeKelas) {
           alert('Error: Kode kelas tidak ditemukan!');
           return;
       }
       
       // Update button jadi "Generating PDF..."
       const btn = event.target.closest('button');
       const originalText = btn.innerHTML;
       btn.innerHTML = '⏳ Generating PDF...';
       btn.disabled = true;
       
       try {
           // Panggil export_rekapan_pdf.php
           const downloadLink = document.createElement('a');
           downloadLink.href = 'export_rekapan_pdf.php?class=' + encodeURIComponent(kodeKelas);
           downloadLink.click();
           
           // Reset button
           setTimeout(() => {
               btn.innerHTML = originalText;
               btn.disabled = false;
           }, 2000);
           
       } catch (error) {
           console.error('Error:', error);
           alert('Gagal menggenerate PDF. Silakan coba lagi.');
           btn.innerHTML = originalText;
           btn.disabled = false;
       }
   }
   ```

---

### ✨ File BARU dibuat:

#### [php-source/export_rekapan_pdf.php](./export_rekapan_pdf.php)

**Fungsi:**
- Handle request dari tombol Export PDF
- Query data dari database (kelas, aktivitas, mahasiswa, absensi)
- Generate HTML template untuk PDF
- Render dengan Dompdf
- Output file PDF untuk download otomatis

**Fitur:**
- ✅ Security check (Session validation)
- ✅ Error handling (404, 403, 500)
- ✅ Landscape orientation untuk tabel lebar
- ✅ Page break otomatis
- ✅ Footer dengan halaman dan timestamp
- ✅ Legend warna status
- ✅ Filename dinamis dengan timestamp

---

#### [composer.json](./composer.json)

**Tujuan:** Dependency management untuk install Dompdf library

```json
{
    "require": {
        "dompdf/dompdf": "^2.0"
    }
}
```

**Dihasilkan juga:** 
- `composer.lock` - Lock dependencies ke versi tertentu (auto-generated)
- `vendor/` folder - Tempat library disimpan (auto-generated)

---

## 🎨 FITUR PDF YANG DIHASILKAN

### Layout PDF:

```
╔═══════════════════════════════════════════════════╗
║              📋 REKAPAN ABSENSI                  ║
├─────────────────┬─────────────────┬──────────────┤
│ Mata Kuliah     │ Kode Kelas      │ SKS          │
│ Pemrograman Web │ TI22A           │ 3            │
╚═════════════════╩═════════════════╩══════════════╝

╔════════════════════════════════════════════════════════╗
║ TABEL ABSENSI MAHASISWA                              ║
├──────────────────┬────┬─────┬─────┬─────┬──────────┤
│ Nama Mahasiswa   │Total│22/05│23/05│24/05│ ...    │
├──────────────────┼────┼─────┼─────┼─────┼──────────┤
│ Adi Kurniawan    │3/4 │ H   │ H   │ H   │ S      │
│ Budi Santoso     │2/4 │ H   │ S   │ A   │ H      │
│ Citra Wijaya     │4/4 │ H   │ H   │ H   │ H      │
│ ...              │... │ ... │ ... │ ... │ ...    │
╚══════════════════╩════╩═════╩═════╩═════╩════════╝

Keterangan Status:
[H] Hadir  [S] Sakit  [I] Izin  [A] Alfa

Dokumen ini dibuat secara otomatis oleh Sistem Absensi
Tanggal Cetak: 31/05/2026 14:30:45

═══════════════════════════════════════════════════════
Halaman 1 dari 2
```

### Style PDF:
- 📐 **Paper**: A4 Landscape (lebih lebar untuk banyak tanggal)
- 🎨 **Header**: Biru (#0084ff) dengan background
- 🌈 **Status Badge**: H (Hijau) | S (Kuning) | I (Biru) | A (Merah)
- 📊 **Alternating Rows**: Warna abu-abu untuk readability
- 📄 **Page Break**: Otomatis setiap halaman baru

---

## 🐛 TROUBLESHOOTING

### Error: "Class 'Dompdf\Dompdf' not found"

**Solusi:**
```bash
# Verifikasi Composer install selesai
ls vendor/dompdf/

# Jika tidak ada, jalankan lagi:
composer install

# Clear PHP cache jika perlu:
composer dump-autoload
```

---

### Error: "Composer not found"

**Solusi:**
1. Download dari https://getcomposer.org/download/
2. Install di C:\Program Files\Composer\
3. Restart terminal dan coba lagi

---

### PDF tidak download, malah buka di browser

**Penyebab:** Dompdf menghasilkan PDF tapi tidak di-stream untuk download
**Solusi:** Sudah ditangani dengan `Attachment => true` di line export_rekapan_pdf.php

---

### Tabel panjang tidak rapi di halaman kedua

**Fitur Dompdf:** Sudah handle page break otomatis
- Table header repeat di setiap halaman
- Row tidak terpotong di tengah halaman
- Footer dengan nomor halaman

---

## 📋 CHECKLIST SETELAH SETUP

- [ ] Folder `vendor/` sudah ada di root project
- [ ] File `export_rekapan_pdf.php` sudah ada
- [ ] File `rekapan_absen.php` sudah di-update
- [ ] File `composer.json` ada
- [ ] Test tombol "Export PDF" - file PDF download
- [ ] Buka PDF dengan Adobe Reader - tabel rapi
- [ ] Test dengan 50+ mahasiswa - page break otomatis

---

## 🎓 NEXT STEPS (Optional)

Jika ingin customize lebih lanjut:

1. **Edit style PDF** → Update section `<style>` di `export_rekapan_pdf.php`
2. **Ganti warna** → Edit color codes (#0084ff, #28a745, dll)
3. **Tambah signature/TTD** → Add image di footer
4. **Include foto mahasiswa** → Query foto dari tabel, embed base64
5. **Export format lain** → Dompdf juga support PNG, Image, Canvas

---

## 📞 SUPPORT

Jika ada issue:
1. Check error di `error_log` PHP
2. Verifikasi database connection di `db_connect.php`
3. Pastikan user session valid (Role = 'd' = Dosen)
4. Lihat console error di browser F12 → Console

---

**Setup selesai! 🎉 Sekarang tombol Export PDF siap digunakan.**
