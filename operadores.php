<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

if ($method === 'GET') {
    $operadores = [];
    $res = $db->query("
        SELECT o.id, o.nombre, o.dpi, o.telefono, o.turno,
               e.nombre AS estacion, e.id AS estacion_id
        FROM operador o
        LEFT JOIN estacion e ON o.estacion_id = e.id
        ORDER BY o.nombre
    ");
    while ($row = $res->fetch_assoc()) $operadores[] = $row;
    echo json_encode($operadores);

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre     = $db->real_escape_string($data['nombre']);
    $dpi        = $db->real_escape_string($data['dpi'] ?? '');
    $telefono   = $db->real_escape_string($data['telefono'] ?? '');
    $estacion_id= $data['estacion_id'] ? intval($data['estacion_id']) : 'NULL';
    $turno      = $db->real_escape_string($data['turno'] ?? 'Matutino');
    $db->query("INSERT INTO operador (nombre, dpi, telefono, estacion_id, turno) VALUES ('$nombre','$dpi','$telefono',$estacion_id,'$turno')");
    echo json_encode(['id' => $db->insert_id]);

} elseif ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $db->query("DELETE FROM operador WHERE id = $id");
    echo json_encode(['ok' => true]);
}

$db->close();
