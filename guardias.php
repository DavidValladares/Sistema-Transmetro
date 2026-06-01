<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

if ($method === 'GET') {
    $guardias = [];
    $res = $db->query("
        SELECT g.id, g.nombre, g.dpi, g.telefono, g.acceso, g.turno,
               e.nombre AS estacion, e.id AS estacion_id
        FROM guardia g
        LEFT JOIN estacion e ON g.estacion_id = e.id
        ORDER BY e.nombre, g.nombre
    ");
    while ($row = $res->fetch_assoc()) $guardias[] = $row;
    echo json_encode($guardias);

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre     = $db->real_escape_string($data['nombre']);
    $dpi        = $db->real_escape_string($data['dpi'] ?? '');
    $telefono   = $db->real_escape_string($data['telefono'] ?? '');
    $estacion_id= $data['estacion_id'] ? intval($data['estacion_id']) : 'NULL';
    $acceso     = $db->real_escape_string($data['acceso'] ?? '');
    $turno      = $db->real_escape_string($data['turno'] ?? 'Matutino');
    $db->query("INSERT INTO guardia (nombre, dpi, telefono, estacion_id, acceso, turno) VALUES ('$nombre','$dpi','$telefono',$estacion_id,'$acceso','$turno')");
    echo json_encode(['id' => $db->insert_id]);

} elseif ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $db->query("DELETE FROM guardia WHERE id = $id");
    echo json_encode(['ok' => true]);
}

$db->close();
