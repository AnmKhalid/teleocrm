<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '1234');
define('DB_NAME', 'teleocrm');
define('SITE_NAME', 'TeleoCRM');
define('BASE_URL', 'http://localhost/teleocrm');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;color:#c0392b;">
        <h2>Database Connection Failed</h2>
        <p>' . $conn->connect_error . '</p>
        <p>Make sure XAMPP is running and you have imported <code>database.sql</code></p>
    </div>');
}

$conn->set_charset('utf8mb4');
