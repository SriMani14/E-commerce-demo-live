<?php
// ============================================================
//  Database + admin settings — the ONLY place to edit.
//  Choose ONE database below: set $useDb to 'aiven' or 'infinityfree'.
// ============================================================

$useDb = 'infinityfree';   // 'aiven'  or  'infinityfree'

if ($useDb === 'aiven') {
    // ---- Aiven console > MySQL service > Overview ----
    $dbserver   = "mysql-98a56e9-alphamaxteam7-6347.i.aivencloud.com";
    $dbport     = 10435;
    $dbusername = "avnadmin";
    $dbpassword = "YOUR_DB_PASSWORD";   // paste with Aiven's copy button to be sure
    $dbase      = "defaultdb";
    $dbssl      = true;                          // Aiven requires SSL
} else {
    // ---- InfinityFree Control Panel > MySQL Databases ----
    $dbserver   = "sql310.infinityfree.com";     // MySQL Hostname
    $dbport     = 3306;
    $dbusername = "if0_43694740";                // MySQL Username
    $dbpassword = "YOUR_DB_PASSWORD";                 // hosting account password
    $dbase      = "";                            // <-- PUT your MySQL DB Name here, e.g. "if0_43694740_shop"
    $dbssl      = false;                         // InfinityFree MySQL: no SSL
}
$dbca = __DIR__ . '/ca.pem';                     // only used when $dbssl = true

// ---- Admin login (used by login.php) — change the password! ----
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'YOUR_ADMIN_PASSWORD');

// Returns a mysqli connection. Check $conn->connect_error after calling.
function db_connect(): mysqli
{
    global $dbserver, $dbport, $dbusername, $dbpassword, $dbase, $dbssl, $dbca;

    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_init();
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);

    $flags = 0;
    if ($dbssl) {
        if (is_file($dbca)) {
            $conn->ssl_set(null, null, $dbca, null, null);
            $flags = MYSQLI_CLIENT_SSL;
        } else {
            // ca.pem missing: still encrypted, but the server certificate is not verified
            $flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
        }
    }

    @$conn->real_connect($dbserver, $dbusername, $dbpassword, $dbase !== '' ? $dbase : null, $dbport, null, $flags);
    if (!$conn->connect_errno) {
        $conn->set_charset('utf8mb4');
        if ($dbase === '') {
            // No name given: use this user's database that contains the shop tables
            $res = $conn->query("SHOW DATABASES");
            while ($res && ($row = $res->fetch_row())) {
                if (in_array($row[0], ['information_schema', 'mysql', 'performance_schema', 'sys'], true)) {
                    continue;
                }
                $chk = $conn->query("SHOW TABLES FROM `" . $conn->real_escape_string($row[0]) . "` LIKE 'euser_details'");
                if ($chk && $chk->num_rows > 0) {
                    $dbase = $row[0];
                    break;
                }
            }
            if ($dbase !== '') {
                $conn->select_db($dbase);
            } elseif (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'dbtest.php') {
                die("The shop database is not set up yet: create a database in InfinityFree > MySQL Databases "
                  . "and import ecommerce_db.sql in phpMyAdmin.");
            }
        }
    }
    // back to PHP 8's default error mode for queries
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    return $conn;
}
