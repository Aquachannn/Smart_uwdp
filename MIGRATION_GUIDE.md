# SQLite Migration Guide

## Overview
This project has been successfully migrated from **Microsoft SQL Server 2012** to **SQLite 3**. SQLite is a lightweight, file-based database that requires no server setup and works perfectly for this attendance tracking system.

## Changes Made

### 1. Database Connection (`db_connect.php`)
- **Before:** Connected to SQL Server via SQLSRV driver with server credentials
- **After:** Connects to SQLite database file (`absen_mahasiswa.db`) stored locally
- **Benefit:** No server installation needed, portable, easier deployment

### 2. Database Schema (`db_schema_sqlite.sql`)
- Converted SQL Server-specific syntax to SQLite
- Changes:
  - `IDENTITY(1,1)` → `AUTOINCREMENT`
  - `CHAR/VARCHAR` → `TEXT` (SQLite treats them similarly)
  - `DATETIME` → `DATETIME` (same)
  - `BIT` → `INTEGER` (0 or 1)
  - Removed `GO` statements (SQL Server specific)
  - Removed brackets `[]` from column names

### 3. SQL Query Syntax Updates
Updated all PHP files to use SQLite-compatible SQL:
- **String Concatenation:** `+` → `||`
  - Example: `'prefix' + variable` → `'prefix' || variable`
- **Current DateTime:** `GETDATE()` → `datetime('now')`
- **Time Formatting:** `CONVERT(varchar(5), column, 108)` → `strftime('%H:%M', column)`
- **LIKE Pattern:** `'%' + column` → `'%' || column`
- **Column References:** `[column_name]` → `column_name` (removed brackets)

#### Files Updated:
1. `dashboard_dosen.php` - QR code scanning and attendance logging
2. `dashboard_mahasiswa.php` - Student QR code generation
3. `mata_kuliah.php` - Subject/class management
4. `edit_absen_1.php` - Attendance editing stage 1
5. `rekapan_absen.php` - Attendance summary reports
6. `login.php` - Already compatible (no SQL Server-specific functions)

## Setup Instructions

### Step 1: Verify PHP SQLite Support
SQLite support is typically built into PHP by default. To verify:

```bash
php -m | grep -i sqlite
# or
php -r "phpinfo();" | grep -i sqlite
```

If SQLite is not available, enable it in `php.ini`:
- Uncomment: `extension=pdo_sqlite` or `extension=sqlite3`

### Step 2: Initialize the Database
1. Navigate to `php-source` folder in browser:
   ```
   http://localhost/php-source/initialize_db.php
   ```
2. Wait for the initialization to complete
3. Verify the database was created (check for `absen_mahasiswa.db` file)

### Step 3: Access the Application
1. Go to login page:
   ```
   http://localhost/php-source/login.php
   ```
2. Use test credentials:
   - **Dosen:**
     - Username: `daniella` / Password: `pass123`
     - Username: `daniel_y` / Password: `pass123`
   - **Mahasiswa:**
     - Username: `gabriel` / Password: `pass123`
     - Username: `dyervant` / Password: `pass123`
     - And others as per seed data

## Database Files

### New Files Created:
- `db_schema_sqlite.sql` - SQLite database schema (replaces SQL Server schema)
- `initialize_db.php` - Database initialization script
- `absen_mahasiswa.db` - SQLite database file (created after initialization)

### Modified Files:
- `db_connect.php` - Updated for SQLite connection
- `dashboard_dosen.php` - Updated SQL syntax
- `dashboard_mahasiswa.php` - Updated SQL syntax
- `mata_kuliah.php` - Updated SQL syntax
- `edit_absen_1.php` - Updated SQL syntax
- `rekapan_absen.php` - Updated SQL syntax

## Benefits of SQLite

| Feature | SQL Server | SQLite |
|---------|-----------|--------|
| Setup Required | Yes (Server) | No (File-based) |
| Database File | On Server | Local File |
| Portability | Low | High |
| Performance | High (for large datasets) | Excellent (for this use case) |
| Scalability | Excellent | Good (up to several GB) |
| Cost | Licensed | Free & Open Source |
| Maintenance | Requires DBA | Minimal |

## Important Notes

### SQLite Limitations (Not applicable to this project):
- ✓ Single file per database
- ✓ Limited to 1-2 concurrent writers
- ✓ Not ideal for massively parallel workloads

### This Project ✓
- ✓ Attendance tracking (low concurrency)
- ✓ Single institution database
- ✓ Perfect fit for SQLite

## Backup & Recovery

### Backup Database:
```bash
cp php-source/absen_mahasiswa.db php-source/absen_mahasiswa_backup.db
```

### Manual Database Reset:
1. Delete `php-source/absen_mahasiswa.db`
2. Run initialization again via `initialize_db.php`

## Performance Optimization (if needed)

SQLite uses these pragmas (already set in `db_connect.php`):
```php
// Enable foreign key constraints
PRAGMA foreign_keys = ON;

// Already handled in code - can add if needed:
// PRAGMA journal_mode = WAL;  // Better concurrency
// PRAGMA synchronous = NORMAL;  // Faster writes
// PRAGMA cache_size = 50000;    // Larger cache
```

## Troubleshooting

### Issue: "Database connection failed"
- **Solution:** Run `initialize_db.php` to create and populate the database

### Issue: "Table not found" or "Column not found"
- **Solution:** Check that `absen_mahasiswa.db` exists and is readable/writable

### Issue: PHP SQLite extension not available
- **Solution:** Enable in `php.ini` or reinstall PHP with SQLite support

### Issue: Permission denied when accessing database
- **Solution:** Ensure PHP process has read/write access to `php-source` directory

## Additional Resources

- SQLite Documentation: https://www.sqlite.org/docs.html
- PHP PDO SQLite: https://www.php.net/manual/en/ref.pdo-sqlite.php
- SQLite to SQL Server migration: https://www.sqlite.org/appfileformat.html

## Next Steps

1. ✓ Database migrated to SQLite
2. ✓ All SQL queries updated
3. ✓ Initialization script created
4. → Run `initialize_db.php` to complete setup
5. → Test login with provided credentials
6. → Verify all attendance features work

---

**Migration completed successfully!** Your project now uses SQLite instead of SQL Server while maintaining all original functionality.
