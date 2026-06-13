# Quick Start - SQLite Migration

## 🚀 Getting Started in 3 Steps

### Step 1: Initialize Database
Visit in your browser:
```
http://localhost/php-source/initialize_db.php
```
You should see green checkmarks indicating success.

### Step 2: Login to Application
Visit:
```
http://localhost/php-source/login.php
```

### Step 3: Test Credentials
**For Lecturers (Dosen):**
- Username: `daniella` or `daniel_y`
- Password: `pass123`

**For Students (Mahasiswa):**
- Username: `gabriel`, `dyervant`, `yeililay`, `choling`, `restu`, `muhtadi`, or `yeli`
- Password: `pass123`

---

## ✅ What Was Changed

| Component | Before | After |
|-----------|--------|-------|
| Database | SQL Server 2012 | SQLite 3 |
| Connection | Network (SQLSRV) | File-based (PDO SQLite) |
| Server Required | Yes | No |
| Setup Complexity | Complex | Simple |

## 📁 Key Files

- **`db_connect.php`** - Database connection (updated for SQLite)
- **`initialize_db.php`** - Run this once to create and populate database
- **`db_schema_sqlite.sql`** - Database structure (SQLite format)
- **`absen_mahasiswa.db`** - Your database file (created after initialization)

## 🔧 Requirements

- PHP 5.3.6+ (SQLite is built-in)
- Web server (Apache, Nginx, PHP built-in server, etc.)
- **No external database server needed!**

## ❓ Issues?

1. **"Table not found" error**
   - Solution: Did you run `initialize_db.php`? Run it again if needed.

2. **"Permission denied" error**
   - Solution: Make sure PHP can write to `php-source` folder
   - On Windows: Usually not an issue
   - On Linux: `chmod 755 php-source/`

3. **Database won't initialize**
   - Check PHP error logs
   - Verify SQLite extension is enabled: `php -m | grep sqlite`

## 📚 Full Documentation

See `MIGRATION_GUIDE.md` for complete technical details and troubleshooting.

---

**Enjoy your SQLite-powered attendance system!** ✨
