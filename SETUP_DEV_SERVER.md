# Setup Server untuk Akses Multi-Device

## 🔧 Penyebab Masalah Login

Masalah "Gagal terhubung ke server" terjadi karena:
1. **Frontend dan Backend tidak tersinkronisasi** - frontend mengirim JSON, backend mengharapkan form data
2. **Server tidak bisa diakses dari device lain** - hanya berjalan di localhost
3. **Database belum ter-inisialisasi** atau path salah

**Solusi sudah diterapkan:**
- ✅ Login.php diperbaiki untuk menerima JSON request
- ✅ Mengirimkan JSON response yang sesuai
- ✅ Database path sudah dikonfigurasikan

## 📋 Langkah Setup Untuk Akses Multi-Device

### 1. **Pastikan Database Sudah Ada**

Jalankan initialize database jika belum ada:
```bash
# Di terminal / PowerShell
cd php-source
php initialize_db.php
```

Output yang benar: Database berhasil dibuat dengan tabel-tabel login, mahasiswa, dosen, dll.

---

### 2. **Setup Frontend + Backend (Opsi A: Menggunakan npm + PHP Built-in)**

#### Terminal 1 - Jalankan Frontend (Vite React)
```bash
npm run dev
```
Output: `VITE v6.2.3 ready in XXX ms`

Akses dari device lain: `http://<IP-KOMPUTER>:3000`
(Cari IP komputer dengan: `ipconfig` di Windows, lihat IPv4 Address)

#### Terminal 2 - Jalankan PHP Development Server
```bash
cd php-source
php -S 0.0.0.0:8000
```
Output: `Development Server running at http://0.0.0.0:8000`

**PENTING:** Frontend di port 3000 akan fetch ke `/php-source/login.php`
Pastikan URL resolver di aplikasi mengarah ke backend server yang tepat.

---

### 3. **Setup Frontend + Backend (Opsi B: Menggunakan Express Proxy - RECOMMENDED)**

Jika ingin satu port untuk semua, gunakan express proxy:

```bash
npm run dev
# Vite sudah include express proxy di vite.config.ts
```

Pastikan `vite.config.ts` sudah include proxy untuk `/php-source/`:

```typescript
server: {
  middlewareMode: false,
  host: '0.0.0.0',
  port: 3000,
  proxy: {
    '/php-source': {
      target: 'http://localhost:8000',
      changeOrigin: true,
      rewrite: (path) => path.replace(/^\/php-source/, '')
    }
  }
}
```

---

### 4. **Untuk Development di Localhost (Lokal PC)**

Cukup jalankan:
```bash
npm run dev
```

Buka: `http://localhost:3000`

Pastikan database dan login.php sudah fixed ✅

---

## 🔍 Troubleshooting

### Error: "Gagal terhubung ke server"
**Solusi:**
1. Pastikan PHP server berjalan: `php -S 0.0.0.0:8000`
2. Pastikan database file ada: `php-source/absen_mahasiswa.db`
3. Cek console browser (F12) untuk melihat detail error dari fetch

### Error: "Database connection failed"
**Solusi:**
1. Jalankan: `php php-source/initialize_db.php`
2. Pastikan folder `php-source/` bisa ditulis (write permission)

### Error: "Tidak bisa akses dari device lain"
**Solusi:**
1. Ganti `localhost` dengan IP komputer Anda
   - Windows: `ipconfig` → IPv4 Address (misal: `192.168.1.100`)
   - Access: `http://192.168.1.100:3000`
2. Pastikan firewall tidak memblokir port 3000 dan 8000
3. Pastikan device lain di jaringan yang sama (WiFi yang sama)

---

## 📱 Testing Login

### Test Credentials
Setelah database ter-inisialisasi, cek data default di `db_schema_sqlite.sql`

Contoh (jika sudah ada data):
- **Username:** `admin` (atau sesuai data di database)
- **Password:** `password` (atau sesuai data di database)
- **Role:** Pilih "Mahasiswa" atau "Dosen"

---

## 🚀 Production Setup (Optional)

Untuk deployment ke production, gunakan:
- **Web Server:** Apache, Nginx, atau IIS
- **PHP:** PHP 7.4+
- **Database:** SQLite3 atau migrate ke MySQL/PostgreSQL

Dokumentasi lebih lengkap ada di `php-source/INSTRUCTIONS.md` dan `MIGRATION_GUIDE.md`
