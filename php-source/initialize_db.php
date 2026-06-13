<?php
/**
 * initialize_db.php (with temporary FK disable for seed)
 *
 * - Opens (or creates) SQLite DB at php-source/absen_mahasiswa.db
 * - Reads a single SQL file (db_schema_sqlite.sql) that may contain both
 *   schema (CREATE TABLE ...) and seed data (INSERT ...).
 * - Executes statements one by one.
 *   - Schema statements run with foreign keys ON.
 *   - When the first DML (INSERT/UPDATE/DELETE/REPLACE) is encountered,
 *     the script temporarily disables foreign keys (PRAGMA foreign_keys = OFF)
 *     and starts a transaction to run seed statements faster and avoid FK ordering issues.
 *   - After all statements are processed, foreign keys are re-enabled and
 *     PRAGMA foreign_key_check is executed to report any violations.
 * - Does NOT delete or unlink the existing database file.
 *
 * Usage:
 *  - Place this file in the same folder as db_schema_sqlite.sql
 *  - Open in browser: http://localhost/php-source/initialize_db.php
 *  - Or run from CLI: php initialize_db.php
 */

$dbPath = __DIR__ . '/absen_mahasiswa.db';
$sqlFile = __DIR__ . '/db_schema_sqlite.sql';

try {
    // 1) Open or create DB (do not delete)
    $dsn = "sqlite:" . $dbPath;
    $conn = new PDO($dsn, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Output helper (works in CLI and browser)
    function out($msg) {
        if (php_sapi_name() === 'cli') {
            echo strip_tags($msg) . PHP_EOL;
        } else {
            echo $msg . "<br/>\n";
        }
    }

    out("<h2>SQLite Initialization (no DB deletion)</h2>");
    out("<strong>Database:</strong> " . htmlspecialchars($dbPath));

    // 2) Ensure foreign keys are enabled by default for schema execution
    $conn->exec('PRAGMA foreign_keys = ON;');
    out("✓ Foreign keys enabled (for schema execution)");

    // 3) Read SQL file
    if (!file_exists($sqlFile)) {
        throw new Exception("Schema file not found at: $sqlFile");
    }
    $sqlContent = file_get_contents($sqlFile);
    if ($sqlContent === false) {
        throw new Exception("Failed to read schema file: $sqlFile");
    }

    // 4) Normalize and clean SQL content
    $sqlContent = preg_replace('/\x{FEFF}/u', '', $sqlContent); // remove BOM
    $sqlContent = str_replace("\r\n", "\n", $sqlContent);

    // Remove full-line comments that start with -- (keep inline comments)
    $lines = explode("\n", $sqlContent);
    $cleanLines = [];
    foreach ($lines as $line) {
        $trim = ltrim($line);
        if (strpos($trim, '--') === 0) continue;
        $cleanLines[] = $line;
    }
    $cleanSql = implode("\n", $cleanLines);

    // 5) Split into statements by semicolon (pragmatic)
    $rawParts = explode(';', $cleanSql);
    $statements = [];
    foreach ($rawParts as $part) {
        $stmt = trim($part);
        if ($stmt === '') continue;
        $statements[] = $stmt;
    }

    out("Parsed " . count($statements) . " SQL statements from schema file.");

    // 6) Execute statements sequentially
    $inSeedTransaction = false;
    $fkTemporarilyDisabled = false;
    $executed = 0;
    $skipped = 0;
    $warnings = [];

    foreach ($statements as $idx => $statement) {
        $firstWord = strtoupper(strtok($statement, " \n\t\r"));

        // If we encounter the first DML statement, disable foreign keys and start transaction
        if (!$inSeedTransaction && in_array($firstWord, ['INSERT', 'UPDATE', 'DELETE', 'REPLACE'])) {
            try {
                // Disable foreign keys temporarily to avoid ordering FK issues during seed
                $conn->exec('PRAGMA foreign_keys = OFF;');
                $fkTemporarilyDisabled = true;
                out("<span style='color:blue;'>PRAGMA foreign_keys = OFF (temporary) — starting seed transaction</span>");
            } catch (PDOException $e) {
                $warnings[] = "Could not disable foreign keys: " . $e->getMessage();
            }

            try {
                $conn->beginTransaction();
                $inSeedTransaction = true;
            } catch (PDOException $e) {
                $warnings[] = "Could not start transaction for seed: " . $e->getMessage();
            }
        }

        // Execute statement
        try {
            $conn->exec($statement);
            $executed++;
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            $lower = strtolower($msg);

            // Handle common, expected constraint messages gracefully
            if (strpos($lower, 'already exists') !== false) {
                $skipped++;
                continue;
            }

            if (strpos($lower, 'unique constraint failed') !== false ||
                strpos($lower, 'unique constraint') !== false ||
                strpos($lower, 'foreign key constraint failed') !== false ||
                strpos($lower, 'constraint failed') !== false) {
                $skipped++;
                $warnings[] = "Skipped statement #".($idx+1)." due to constraint: " . $msg;
                continue;
            }

            // Other errors: record and continue
            $skipped++;
            $warnings[] = "Warning executing statement #".($idx+1).": " . $msg;
            continue;
        }
    }

    // 7) Commit seed transaction if started
    if ($inSeedTransaction) {
        try {
            $conn->commit();
            out("Transaction committed for seed statements.");
        } catch (PDOException $e) {
            // Attempt rollback on failure
            try { $conn->rollBack(); } catch (Exception $ex) {}
            $warnings[] = "Transaction commit failed: " . $e->getMessage();
        }
    }

    // 8) Re-enable foreign keys if we disabled them
    if ($fkTemporarilyDisabled) {
        try {
            $conn->exec('PRAGMA foreign_keys = ON;');
            out("<span style='color:blue;'>PRAGMA foreign_keys = ON (re-enabled)</span>");
        } catch (PDOException $e) {
            $warnings[] = "Could not re-enable foreign keys: " . $e->getMessage();
        }

        // Run foreign key check and report violations
        try {
            $violations = $conn->query("PRAGMA foreign_key_check;")->fetchAll();
            if (!empty($violations)) {
                out("<strong style='color:orange;'>Foreign key violations detected:</strong>");
                foreach ($violations as $v) {
                    // PRAGMA foreign_key_check returns: table, rowid, parent
                    $table = isset($v['table']) ? $v['table'] : (isset($v[0]) ? $v[0] : '');
                    $rowid = isset($v['rowid']) ? $v['rowid'] : (isset($v[1]) ? $v[1] : '');
                    $parent = isset($v['parent']) ? $v['parent'] : (isset($v[2]) ? $v[2] : '');
                    out("Table: " . htmlspecialchars($table) . " | rowid: " . htmlspecialchars($rowid) . " | missing parent: " . htmlspecialchars($parent));
                }
                out("<span style='color:orange;'>Please fix missing parent rows or adjust seed order / use INSERT OR IGNORE as needed.</span>");
            } else {
                out("<span style='color:green;'>✓ No foreign key violations (PRAGMA foreign_key_check returned no rows).</span>");
            }
        } catch (PDOException $e) {
            $warnings[] = "Could not run PRAGMA foreign_key_check: " . $e->getMessage();
        }
    }

    // 9) Summary and warnings
    out("<strong>Execution summary:</strong>");
    out("Statements executed: " . $executed);
    out("Statements skipped: " . $skipped);

    if (!empty($warnings)) {
        out("<strong>Warnings:</strong>");
        foreach ($warnings as $w) {
            out("<span style='color:orange;'>" . htmlspecialchars($w) . "</span>");
        }
    }

    // 10) List tables present
    try {
        $tables = $conn->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll();
        out("<strong>Tables present:</strong>");
        if (count($tables) === 0) {
            out("<em>none</em>");
        } else {
            foreach ($tables as $t) {
                out("- " . htmlspecialchars($t['name']));
            }
        }
    } catch (PDOException $e) {
        out("<span style='color:red;'>Could not list tables: " . htmlspecialchars($e->getMessage()) . "</span>");
    }

    // 11) Optional: show counts for common tables if they exist
    $checkTables = ['Tabel_Login','Tabel_Dosen','Tabel_Mahasiswa','Tabel_Kelas','Tabel_Aktivitas','Tabel_Absen','Tabel_Anggota_Kelas','Tabel_Mata_Kuliah'];
    out("<strong>Row counts (if table exists):</strong>");
    foreach ($checkTables as $t) {
        try {
            $row = $conn->query("SELECT COUNT(*) as cnt FROM " . $t)->fetch();
            $cnt = $row ? (int)$row['cnt'] : 0;
            out($t . ": " . $cnt);
        } catch (PDOException $e) {
            out($t . ": <em>not present</em>");
        }
    }

    out("<span style='color:green; font-weight:bold;'>Initialization finished (DB not deleted).</span>");
    out("<a href='login.php'>Go to Login Page</a>");

} catch (Exception $e) {
    // Fatal error
    if (php_sapi_name() === 'cli') {
        echo "ERROR: " . $e->getMessage() . PHP_EOL;
    } else {
        echo "<p style='color:red;'><strong>ERROR:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    exit(1);
}
?>
