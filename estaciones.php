<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre   = $db->real_escape_string($data['nombre']);
    $linea_id = intval($data['linea_id']);
    $accesos  = intval($data['accesos'] ?? 2);
    $guardias = intval($data['guardias'] ?? 1);
    $dist     = floatval($data['distancia_anterior'] ?? 0);
    $res = $db->query("SELECT COALESCE(MAX(orden),0)+1 AS next FROM estacion WHERE linea_id = $linea_id");
    $orden = $res->fetch_assoc()['next'];
    $db->query("INSERT INTO estacion (nombre, linea_id, orden, accesos, guardias, distancia_anterior) VALUES ('$nombre', $linea_id, $orden, $accesos, $guardias, $dist)");
    echo json_encode(['id' => $db->insert_id, 'nombre' => $nombre, 'orden' => $orden, 'accesos' => $accesos, 'guardias' => $guardias, 'distancia_anterior' => $dist]);

} elseif ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $db->query("DELETE FROM estacion WHERE id = $id");
    echo json_encode(['ok' => true]);
}

$db->close();
