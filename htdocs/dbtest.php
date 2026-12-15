<?php
// Database connection check. DELETE THIS FILE after it shows "Connected".
require_once __DIR__ . '/db.php';

$conn = db_connect();   // also fills $dbase when it is found automatically

$mask = strlen($dbpassword) > 3
    ? substr($dbpassword, 0, 2) . str_repeat('*', strlen($dbpassword) - 3) . substr($dbpassword, -1)
    : '(too short)';

echo "<h3>Settings this server is using (from db.php)</h3><pre>";
echo "Database type : " . htmlspecialchars($useDb) . "\n";
echo "Hostname      : " . htmlspecialchars($dbserver) . "\n";
echo "Port          : " . (int)$dbport . "\n";
echo "Username      : " . htmlspecialchars($dbusername) . "\n";
echo "Password      : " . htmlspecialchars($mask) . "  (" . strlen($dbpassword) . " characters)\n";
echo "Database name : " . htmlspecialchars($dbase !== '' ? $dbase : '(not found)') . "\n";
echo "db.php saved  : " . date('Y-m-d H:i:s', filemtime(__DIR__ . '/db.php')) . " (server time)\n";
echo "</pre>";

if ($conn->connect_error) {
    echo "<h2 style='color:red'>Not connected</h2><p>" . htmlspecialchars($conn->connect_error) . "</p>";
    echo "<p>Access denied = wrong password or wrong sqlXXX hostname. Unknown host = wrong hostname.</p>";
    exit;
}

if ($dbase === '') {
    echo "<h2 style='color:orange'>Logged in, but no database with the shop tables was found</h2>";
    echo "<h3>Databases this login can see</h3><pre>";
    try {
    $dbs = $conn->query("SHOW DATABASES");
    $any = false;
    while ($dbs && ($d = $dbs->fetch_row())) {
        if (in_array($d[0], ['information_schema', 'mysql', 'performance_schema', 'sys'], true)) continue;
        $any = true;
        $t = $conn->query("SHOW TABLES FROM `" . $conn->real_escape_string($d[0]) . "`");
        $names = [];
        while ($t && ($r = $t->fetch_row())) $names[] = $r[0];
        echo htmlspecialchars($d[0]) . "  ->  " . count($names) . " tables"
           . ($names ? ": " . htmlspecialchars(implode(', ', array_slice($names, 0, 15))) : " (EMPTY: import ecommerce_db.sql here)") . "\n";
    }
    if (!$any) echo "(none visible)\n";
    } catch (Throwable $e) {
        echo "This host does not allow listing databases: " . htmlspecialchars($e->getMessage()) . "\n";
        echo "Put the exact database name in db.php (\$dbase line).\n";
    }
    echo "</pre>";
    echo "<p>Create a database in InfinityFree &gt; MySQL Databases and import ecommerce_db.sql in phpMyAdmin.</p>";
    exit;
}

$tables = $conn->query("SHOW TABLES")->num_rows;
echo "<h2 style='color:green'>Connected to the database</h2>";
echo "<p>Tables found: $tables (expected 11)</p>";
