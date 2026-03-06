<?php
/* ============================================================
   db.php  —  Database Connection (PDO)
   Include this file in any page that needs database access.
   Uses PDO for secure, prepared-statement-ready queries.
   ============================================================ */

// ── Database credentials ─────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'education_db');
define('DB_USER',    'root');       // ← change to your MySQL username
define('DB_PASS',    '');           // ← change to your MySQL password
define('DB_CHARSET', 'utf8mb4');

// ── Build DSN (Data Source Name) ─────────────────────────────
$dsn = 'mysql:host=' . DB_HOST
     . ';dbname='    . DB_NAME
     . ';charset='   . DB_CHARSET;

// ── PDO options: error mode, fetch style ────────────────────
$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw exceptions on error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // return associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                   // use native prepared statements
];

// ── Create PDO connection ────────────────────────────────────
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $pdoOptions);
} catch (PDOException $e) {
    // In production, log this error instead of displaying it
    http_response_code(500);
    die('<p style="font-family:sans-serif;color:#c0392b;padding:2rem;">
            <strong>Database connection failed.</strong><br>
            Please check your credentials in <code>db.php</code>.<br>
            <em>' . htmlspecialchars($e->getMessage()) . '</em>
         </p>');
}
