<?php
define('DB_HOST', 'sql313.infinityfree.com');
define('DB_USER', 'if0_42065488');
define('DB_PASS', 'zJfiY8miDw');
define('DB_NAME', 'if0_42065488_transmetro_db');

function getDB() {
   $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        http_response_code(500);
        die(json_encode(['error' => 'Error de conexión: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
