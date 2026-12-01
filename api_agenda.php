<?php

require __DIR__ . '/conexion.php';
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Opciones: ?paciente_id=  ?date=YYYY-MM-DD
    $params = [];
    $wheres = [];

    if (!empty($_GET['paciente_id'])) {
        $wheres[] = "a.paciente_id = ?";
        $params[] = $_GET['paciente_id'];
    }
    if (!empty($_GET['date'])) {
        // eventos que comienzan ese día
        $wheres[] = "DATE(a.fecha_inicio) = ?";
        $params[] = $_GET['date'];
    }

    $sql = "SELECT a.*, p.nombre AS paciente_nombre
            FROM agenda a
            JOIN pacientes p ON p.id = a.paciente_id";

    if ($wheres) {
        $sql .= " WHERE " . implode(" AND ", $wheres);
    }

    $sql .= " ORDER BY a.fecha_inicio ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $events = [];
    foreach ($rows as $r) {
        $events[] = [
            'id' => (string)$r['id'],
            'title' => $r['titulo'],
            'start' => $r['fecha_inicio'],
            'end' => $r['fecha_fin'] ?: null,
            'descripcion' => $r['descripcion'],
            'paciente_id' => $r['paciente_id'],
            'paciente_nombre' => $r['paciente_nombre'],
            'fecha_inicio' => $r['fecha_inicio'],
            // prioridad opcional si la usas (alta/media/baja)
            'prioridad' => $r['prioridad'] ?? null
        ];
    }

    echo json_encode($events);
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) $data = $_POST;

    // campos mínimos: paciente_id, titulo, fecha_inicio
    if (empty($data['paciente_id']) || empty($data['titulo']) || empty($data['fecha_inicio'])) {
        http_response_code(400);
        echo json_encode(['status'=>'error','msg'=>'Missing fields']);
        exit;
    }

    $sql = "INSERT INTO agenda (paciente_id, titulo, descripcion, fecha_inicio, fecha_fin, prioridad)
            VALUES (:paciente_id, :titulo, :descripcion, :fecha_inicio, :fecha_fin, :prioridad)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':paciente_id' => $data['paciente_id'],
        ':titulo' => $data['titulo'],
        ':descripcion' => $data['descripcion'] ?? null,
        ':fecha_inicio' => $data['fecha_inicio'],
        ':fecha_fin' => $data['fecha_fin'] ?? null,
        ':prioridad' => $data['prioridad'] ?? null
    ]);
    $id = $pdo->lastInsertId();
    echo json_encode(['status'=>'ok','id'=>$id]);
    exit;
}

if ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(['status'=>'error','msg'=>'id missing']);
        exit;
    }

    $sql = "UPDATE agenda SET paciente_id=:paciente_id, titulo=:titulo, descripcion=:descripcion, fecha_inicio=:fecha_inicio, fecha_fin=:fecha_fin, prioridad=:prioridad WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':paciente_id' => $data['paciente_id'] ?? null,
        ':titulo' => $data['titulo'] ?? null,
        ':descripcion' => $data['descripcion'] ?? null,
        ':fecha_inicio' => $data['fecha_inicio'] ?? null,
        ':fecha_fin' => $data['fecha_fin'] ?? null,
        ':prioridad' => $data['prioridad'] ?? null,
        ':id' => $data['id']
    ]);
    echo json_encode(['status'=>'ok']);
    exit;
}

if ($method === 'DELETE') {
    parse_str($_SERVER['QUERY_STRING'], $qs);
    if (empty($qs['id'])) {
        http_response_code(400);
        echo json_encode(['status'=>'error','msg'=>'id missing']);
        exit;
    }
    $stmt = $pdo->prepare("DELETE FROM agenda WHERE id = ?");
    $stmt->execute([$qs['id']]);
    echo json_encode(['status'=>'ok']);
    exit;
}

http_response_code(405);
echo json_encode(['status'=>'error','msg'=>'Method not allowed']);