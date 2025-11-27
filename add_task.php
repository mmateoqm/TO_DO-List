<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "db.php";

// Leer JSON del body
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$titulo = $data['titulo'] ?? null;
$descripcion = $data['descripcion'] ?? '';
$fecha = $data['fecha'] ?? null;
$hora = $data['hora'] ?? null;
$prioridad = $data['prioridad'] ?? 'media';
$completada = $data['completada'] ?? 0;

if (!$titulo) {
    echo json_encode(["success" => false, "message" => "Título requerido"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO tasks (titulo, descripcion, fecha, hora, prioridad, completada) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssi", $titulo, $descripcion, $fecha, $hora, $prioridad, $completada);

if ($stmt->execute()) {
    $data['id'] = $conn->insert_id;
    echo json_encode($data);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}

$stmt->close();
$conn->close();
?>