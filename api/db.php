<?php
// MySQL Connection Configuration
define('DB_HOST', 'sql306.infinityfree.com');
define('DB_USER', 'ifo_41502294');
define('DB_PASS', 'tolkun2010');
define('DB_NAME', 'ifo_41502294_xxx');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

$conn->set_charset('utf8mb4');

?>