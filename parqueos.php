<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

if ($method === 'GET') {
    $parqueos = [];
    $res = $db->query("
        SELECT pq.id, pq.codigo, pq.nombre, m.nombre AS municipalidad, pq.capacidad,
               COUNT(b.id) AS asignados
        FROM parqueo pq
        JOIN municipalidad m ON pq.municipalidad_id = m.id
        LEFT JOIN bus b ON b.parqueo_id = pq.id
        GROUP BY pq.id ORDER BY pq.codigo
    ");
    while ($row = $res->fetch_assoc()) $parqueos[] = $row;
    echo json_encode($parqueos);

} elseif ($method === 'POST') {
    $data   = json_decode(file_get_contents('php://input'), true);
    $codigo = $db->real_escape_string($data['codigo']);
    $nombre = $db->real_escape_string($data['nombre']);
    $muni   = $db->real_escape_string($data['municipalidad']);
    $cap    = intval($data['capacidad'] ?? 10);
    $res = $db->query("SELECT id FROM municipalidad WHERE nombre = '$muni'");
    $m = $res->fetch_assoc();
    $muni_id = $m ? $m['id'] : 1;
    $db->query("INSERT INTO parqueo (codigo, nombre, municipalidad_id, capacidad) VALUES ('$codigo','$nombre',$muni_id,$cap)");
    echo json_encode(['id' => $db->insert_id]);

} elseif ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $db->query("DELETE FROM parqueo WHERE id = $id");
    echo json_encode(['ok' => true]);
}

$db->close();
