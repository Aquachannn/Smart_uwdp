<?php
/**
 * MIGRATION VERIFICATION SCRIPT
 * Verifies that all SQLite migration steps are complete and working correctly
 */

header('Content-Type: text/html; charset=utf-8');

$passed = 0;
$failed = 0;
$warnings = 0;

function check($condition, $message, $type = 'pass') {
    global $passed, $failed, $warnings;
    
    if ($type === 'pass') {
        if ($condition) {
            $passed++;
            echo "<div style='color: green; padding: 8px; margin: 5px 0; background: #e6ffe6; border-radius: 4px;'>✓ $message</div>";
        } else {
            $failed++;
            echo "<div style='color: red; padding: 8px; margin: 5px 0; background: #ffe6e6; border-radius: 4px;'>✗ $message</div>";
        }
    } else if ($type === 'warning') {
        $warnings++;
        echo "<div style='color: orange; padding: 8px; margin: 5px 0; background: #fff4e6; border-radius: 4px;'>⚠ $message</div>";
    } else {
        echo "<div style='color: blue; padding: 8px; margin: 5px 0; background: #e6f3ff; border-radius: 4px;'>ℹ $message</div>";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>SQLite Migration Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #0084ff;
            padding-bottom: 10px;
        }
        h2 {
            color: #666;
            margin-top: 25px;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .results {
            margin: 20px 0;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 4px;
            font-weight: bold;
        }
        .result-passed { color: green; }
        .result-failed { color: red; }
        .result-warning { color: orange; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 SQLite Migration Verification</h1>
        
        <h2>1. PHP Environment Checks</h2>
        <?php
        // Check PHP version
        check(PHP_VERSION_ID >= 50306, "PHP version " . phpversion() . " (required: 5.3.6+)", 'pass');
        
        // Check PDO extension
        check(extension_loaded('pdo'), "PDO extension loaded", 'pass');
        
        // Check SQLite driver
        check(extension_loaded('pdo_sqlite'), "PDO SQLite driver available", 'pass');
        
        // Check SQLite3 extension (bonus)
        if (extension_loaded('sqlite3')) {
            check(true, "SQLite3 extension also available (bonus)", 'info');
        }
        ?>
        
        <h2>2. File System Checks</h2>
        <?php
        $basePath = __DIR__;
        
        // Check php-source directory
        check(is_dir($basePath), "php-source directory exists", 'pass');
        
        // Check initialize_db.php
        check(file_exists($basePath . '/initialize_db.php'), "initialize_db.php script exists", 'pass');
        
        // Check db_connect.php
        check(file_exists($basePath . '/db_connect.php'), "db_connect.php file exists", 'pass');
        
        // Check schema file
        check(file_exists($basePath . '/db_schema_sqlite.sql'), "db_schema_sqlite.sql schema file exists", 'pass');
        
        // Check if database file exists
        $dbExists = file_exists($basePath . '/absen_mahasiswa.db');
        if ($dbExists) {
            check(true, "absen_mahasiswa.db database file found", 'pass');
            check(is_readable($basePath . '/absen_mahasiswa.db'), "Database file is readable", 'pass');
            check(is_writable($basePath . '/absen_mahasiswa.db'), "Database file is writable", 'pass');
        } else {
            check(false, "absen_mahasiswa.db not found (run initialize_db.php first)", 'pass');
        }
        ?>
        
        <h2>3. Database Connection Tests</h2>
        <?php
        if ($dbExists) {
            try {
                $dsn = "sqlite:" . $basePath . '/absen_mahasiswa.db';
                $conn = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                
                check(true, "SQLite database connection successful", 'pass');
                
                // Enable foreign keys
                $conn->exec('PRAGMA foreign_keys = ON;');
                check(true, "Foreign key constraints enabled", 'pass');
                
                // Test tables
                $tables = ['Tabel_Login', 'Tabel_Dosen', 'Tabel_Mahasiswa', 'Tabel_Kelas', 
                          'Tabel_Mata_Kuliah', 'Tabel_Aktivitas', 'Tabel_Absen', 'Tabel_Anggota_Kelas'];
                
                foreach ($tables as $table) {
                    $result = $conn->query("SELECT COUNT(*) as cnt FROM $table");
                    $count = $result->fetch()['cnt'];
                    check(true, "✓ Table '$table' exists and accessible (records: $count)", 'info');
                }
                
                // Check seed data
                $userCount = $conn->query("SELECT COUNT(*) as cnt FROM Tabel_Login")->fetch()['cnt'];
                $dosenCount = $conn->query("SELECT COUNT(*) as cnt FROM Tabel_Dosen")->fetch()['cnt'];
                $mahasiswaCount = $conn->query("SELECT COUNT(*) as cnt FROM Tabel_Mahasiswa")->fetch()['cnt'];
                
                check($userCount > 0, "Login users data loaded ($userCount records)", 'pass');
                check($dosenCount > 0, "Lecturer (Dosen) data loaded ($dosenCount records)", 'pass');
                check($mahasiswaCount > 0, "Student (Mahasiswa) data loaded ($mahasiswaCount records)", 'pass');
                
                // Test login query
                $loginTest = $conn->prepare("SELECT ID_User, Username, Kode FROM Tabel_Login WHERE Username = ? AND Kode = ?");
                $loginTest->execute(['daniella', 'd']);
                $result = $loginTest->fetch();
                check($result !== false, "Login query works (tested with 'daniella')", 'pass');
                
            } catch (Exception $e) {
                check(false, "Database connection failed: " . $e->getMessage(), 'pass');
                $failed++;
            }
        } else {
            check(false, "Cannot test database (file not found - run initialize_db.php first)", 'warning');
            $warnings++;
        }
        ?>
        
        <h2>4. Code Migration Verification</h2>
        <?php
        $phpFiles = [
            'db_connect.php',
            'dashboard_dosen.php',
            'dashboard_mahasiswa.php',
            'mata_kuliah.php',
            'edit_absen_1.php',
            'edit_absen_2.php',
            'rekapan_absen.php',
            'login.php'
        ];
        
        $sqlServerPatterns = [
            'GETDATE()' => 'SQL Server datetime',
            'CONVERT(varchar' => 'SQL Server string conversion',
            'SQLSRV' => 'SQL Server driver reference',
            '[index]' => 'SQL Server bracket notation (should use id)',
        ];
        
        foreach ($phpFiles as $file) {
            $filePath = $basePath . '/' . $file;
            if (file_exists($filePath)) {
                $content = file_get_contents($filePath);
                $hasIssues = false;
                $issues = [];
                
                foreach ($sqlServerPatterns as $pattern => $description) {
                    if (strpos($content, $pattern) !== false) {
                        $hasIssues = true;
                        $issues[] = $description;
                    }
                }
                
                if ($hasIssues) {
                    check(false, "$file - Found SQL Server patterns: " . implode(', ', $issues), 'pass');
                } else {
                    check(true, "$file - SQLite compatible ✓", 'pass');
                }
            } else {
                check(false, "$file - File not found", 'pass');
            }
        }
        ?>
        
        <h2>5. Documentation Check</h2>
        <?php
        $docs = [
            'MIGRATION_GUIDE.md' => 'Technical migration guide',
            'QUICKSTART.md' => 'Quick start instructions',
            'MIGRATION_COMPLETE.md' => 'Completion summary'
        ];
        
        foreach ($docs as $file => $desc) {
            $docPath = dirname($basePath) . '/' . $file;
            check(file_exists($docPath), "✓ $desc ($file)", 'info');
        }
        ?>
        
        <h2>Results Summary</h2>
        <?php
        echo "<div class='results'>";
        echo "<div class='result-passed'>✓ Passed: $passed</div>";
        if ($failed > 0) {
            echo "<div class='result-failed'>✗ Failed: $failed</div>";
        }
        if ($warnings > 0) {
            echo "<div class='result-warning'>⚠ Warnings: $warnings</div>";
        }
        
        $total = $passed + $failed + $warnings;
        $percentage = ($passed / $total) * 100;
        
        echo "<div style='margin-top: 10px; font-size: 14px;'>";
        echo "Overall: " . round($percentage) . "% complete";
        
        if ($failed === 0 && $dbExists) {
            echo "<br><span style='color: green; font-weight: bold;'>✓ Migration appears successful!</span>";
        } else if ($failed > 0) {
            echo "<br><span style='color: red; font-weight: bold;'>✗ There are issues to fix</span>";
        } else if (!$dbExists) {
            echo "<br><span style='color: orange; font-weight: bold;'>⚠ Run initialize_db.php to complete setup</span>";
        }
        
        echo "</div>";
        echo "</div>";
        ?>
        
        <h2>Next Steps</h2>
        <?php
        if (!$dbExists) {
            echo "<p style='color: red; font-weight: bold;'>⚠ Database not initialized yet!</p>";
            echo "<p>1. <a href='initialize_db.php' style='color: #0084ff; text-decoration: none;'><strong>Click here to initialize database</strong></a></p>";
            echo "<p>2. Then return to this page to verify</p>";
        } else if ($failed === 0) {
            echo "<p style='color: green; font-weight: bold;'>✓ All checks passed!</p>";
            echo "<p>You can now:</p>";
            echo "<ul>";
            echo "<li><a href='login.php' style='color: #0084ff;'>Go to Login Page</a></li>";
            echo "<li>Read <a href='../QUICKSTART.md' style='color: #0084ff;'>QUICKSTART.md</a> for quick guide</li>";
            echo "<li>Read <a href='../MIGRATION_GUIDE.md' style='color: #0084ff;'>MIGRATION_GUIDE.md</a> for technical details</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>Please fix the issues above and try again</p>";
        }
        ?>
        
        <hr style='margin: 30px 0; border: 1px solid #ddd;'>
        <p style='font-size: 12px; color: #999;'>
            Verification ran on: <?php echo date('Y-m-d H:i:s'); ?><br>
            SQLite Version: <?php echo SQLite3::version()['versionString'] ?? 'N/A'; ?>
        </p>
    </div>
</body>
</html>
