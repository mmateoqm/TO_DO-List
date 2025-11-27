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

$id = $_GET['id'] ?? null;

// Leer JSON del body
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$id) {
    echo json_encode(["success" => false, "message" => "ID requerido"]);
    exit;
}

$titulo = $data['titulo'] ?? null;
$descripcion = $data['descripcion'] ?? '';
$fecha = $data['fecha'] ?? null;
$hora = $data['hora'] ?? null;
$prioridad = $data['prioridad'] ?? 'media';

$stmt = $conn->prepare("UPDATE tasks SET titulo=?, descripcion=?, fecha=?, hora=?, prioridad=? WHERE id=?");
$stmt->bind_param("sssssi", $titulo, $descripcion, $fecha, $hora, $prioridad, $id);

if ($stmt->execute()) {
    $data['id'] = $id;
    echo json_encode($data);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}

$stmt->close();
$conn->close();
?>