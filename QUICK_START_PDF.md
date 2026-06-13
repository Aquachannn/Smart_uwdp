# ⚡ QUICK START - PDF EXPORT DOMPDF

## 3 LANGKAH SETUP (5 MENIT)

### 1️⃣ INSTALL DOMPDF
```bash
cd "c:\Sistem Absen Mahasisw Berbasis Kode QR\SMART"
composer install
```
✅ Selesai jika ada folder `vendor/dompdf/`

### 2️⃣ VERIFIKASI FILE
Pastikan file-file ini ada:
- ✅ `php-source/rekapan_absen.php` (sudah updated)
- ✅ `php-source/export_rekapan_pdf.php` (file baru)
- ✅ `composer.json` (file baru)
- ✅ `vendor/` folder (hasil composer install)

### 3️⃣ TEST
1. Buka: http://localhost/SMART/php-source/rekapan_absen.php?class=TI22A
2. Klik tombol "📄 Export PDF"
3. File PDF otomatis download ✅

---

## ❌ ERROR HANDLING

| Error | Solusi |
|-------|--------|
| `Class 'Dompdf\Dompdf' not found` | Jalankan `composer install` |
| `composer: command not found` | Install Composer dari getcomposer.org |
| PDF tidak download | Clear cache browser, coba lagi |
| Tabel kecil di PDF | Normal, A4 Landscape sudah optimal |

---

## 📦 WHAT'S CHANGED

### Dalam: `rekapan_absen.php`
```diff
- HAPUS: CSS @media print
- UBAH: function exportToPdf() 
  - Dari: window.print()
  - Ke: AJAX call ke export_rekapan_pdf.php
```

### File Baru: `export_rekapan_pdf.php`
- Generate HTML untuk PDF
- Render dengan Dompdf
- Download otomatis

---

## 🎨 PDF OUTPUT

✅ Header dengan judul "REKAPAN ABSENSI"  
✅ Info kelas & mata kuliah  
✅ Tabel matriks absensi (landscape)  
✅ Status badge (H/S/I/A) dengan warna  
✅ Page break otomatis untuk tabel panjang  
✅ Footer dengan nomor halaman & timestamp  
✅ Legend warna status  

---

## 🚀 READY?

Kalau sudah selesai 3 step di atas, sistem PDF sudah siap digunakan!

Pertanyaan? Lihat file lengkap: `SETUP_PDF_EXPORT.md`
