<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

if ($method === 'GET') {
    $buses = [];
    $res = $db->query("
        SELECT b.id, b.codigo, b.capacidad, b.ocupacion,
               l.nombre AS linea, l.id AS linea_id,
               p.nombre AS piloto, p.id AS piloto_id,
               pq.codigo AS parqueo, pq.id AS parqueo_id
        FROM bus b
        LEFT JOIN linea l ON b.linea_id = l.id
        LEFT JOIN piloto p ON b.piloto_id = p.id
        LEFT JOIN parqueo pq ON b.parqueo_id = pq.id
        ORDER BY b.codigo
    ");
    while ($row = $res->fetch_assoc()) $buses[] = $row;
    echo json_encode($buses);

} elseif ($method === 'POST') {
    $data     = json_decode(file_get_contents('php://input'), true);
    $codigo   = $db->real_escape_string($data['codigo']);
    $linea_id = $data['linea_id'] ? intval($data['linea_id']) : 'NULL';
    $piloto_id= $data['piloto_id'] ? intval($data['piloto_id']) : 'NULL';
    $parqueo_id=$data['parqueo_id'] ? intval($data['parqueo_id']) : 'NULL';
    $cap      = intval($data['capacidad'] ?? 80);
    $ocup     = intval($data['ocupacion'] ?? 0);
    $db->query("INSERT INTO bus (codigo, linea_id, piloto_id, parqueo_id, capacidad, ocupacion) VALUES ('$codigo', $linea_id, $piloto_id, $parqueo_id, $cap, $ocup)");
    echo json_encode(['id' => $db->insert_id]);

} elseif ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $db->query("DELETE FROM bus WHERE id = $id");
    echo json_encode(['ok' => true]);
}

$db->close();
