<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

if ($method === 'GET') {
    $lineas = [];
    $res = $db->query("SELECT l.id, l.nombre, m.nombre AS municipalidad FROM linea l JOIN municipalidad m ON l.municipalidad_id = m.id ORDER BY l.id");
    while ($row = $res->fetch_assoc()) {
        $lid = $row['id'];
        $estaciones = [];
        $res2 = $db->query("SELECT * FROM estacion WHERE linea_id = $lid ORDER BY orden");
        while ($e = $res2->fetch_assoc()) $estaciones[] = $e;
        $row['estaciones'] = $estaciones;
        $lineas[] = $row;
    }
    echo json_encode($lineas);

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = $db->real_escape_string($data['nombre']);
    $muni = $db->real_escape_string($data['municipalidad']);
    $res = $db->query("SELECT id FROM municipalidad WHERE nombre = '$muni'");
    $m = $res->fetch_assoc();
    if (!$m) {
        $db->query("INSERT INTO municipalidad (nombre) VALUES ('$muni')");
        $muni_id = $db->insert_id;
    } else {
        $muni_id = $m['id'];
    }
    $db->query("INSERT INTO linea (nombre, municipalidad_id) VALUES ('$nombre', $muni_id)");
    echo json_encode(['id' => $db->insert_id, 'nombre' => $nombre, 'municipalidad' => $muni, 'estaciones' => []]);

} elseif ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $db->query("DELETE FROM linea WHERE id = $id");
    echo json_encode(['ok' => true]);
}

$db->close();
