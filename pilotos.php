<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

if ($method === 'GET') {
    $pilotos = [];
    $res = $db->query("SELECT * FROM piloto ORDER BY nombre");
    while ($row = $res->fetch_assoc()) $pilotos[] = $row;
    echo json_encode($pilotos);

} elseif ($method === 'POST') {
    $data   = json_decode(file_get_contents('php://input'), true);
    $nombre = $db->real_escape_string($data['nombre']);
    $dpi    = $db->real_escape_string($data['dpi'] ?? '');
    $tel    = $db->real_escape_string($data['telefono'] ?? '');
    $muni   = $db->real_escape_string($data['municipio_residencia'] ?? '');
    $edu    = $db->real_escape_string($data['nivel_educativo'] ?? 'Diversificado');
    $estado = $db->real_escape_string($data['estado'] ?? 'activo');
    $db->query("INSERT INTO piloto (nombre, dpi, telefono, municipio_residencia, nivel_educativo, estado) VALUES ('$nombre','$dpi','$tel','$muni','$edu','$estado')");
    echo json_encode(['id' => $db->insert_id]);

} elseif ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $db->query("DELETE FROM piloto WHERE id = $id");
    echo json_encode(['ok' => true]);
}

$db->close();
