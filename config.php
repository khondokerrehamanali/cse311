<?php
declare(strict_types=1);

// ============================================================
// CaponeVault — Database connection settings
// Change these values to match your XAMPP / MySQL setup.
// ============================================================
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');            // XAMPP default: empty password
define('DB_NAME', 'group_project');   // on cPanel: cpaneluser_dbname
define('DB_PORT', 3306);

// Administrator login
define('ADMIN_EMAIL', 'admin@example.com');
define('ADMIN_PASSWORD', '1234');

require_once __DIR__ . '/query_logger.php';

function database(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new LoggedMysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    $db->set_charset('utf8mb4');
    return $db;
}
