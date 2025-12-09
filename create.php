<?php
include 'db.php';

// <<<--- IMPORTANTE
$conn->set_charset("utf8mb4");

// todas las respuestas JSON serán UTF8
header("Content-Type: application/json; charset=UTF-8");

// para que no escape caracteres especiales
$flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

// Verificamos POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obtener JSON
    $json = file_get_contents("php://input");

    // decodificamos como UTF8
    $data = json_decode($json, true);

    if (!$data) {
        echo json_encode(["error" => "JSON inválido o vacío"], $flags);
        exit;
    }

    // Campos
    $rut = $data['rut'] ?? null;
    $nombres = $data['nombres'] ?? null;
    $destino = $data['destino'] ?? null;
    $asunto = $data['asunto'] ?? null;
    $patente = $data['patente'] ?? null;
    $estacionamiento = $data['estacionamiento'] ?? null;
    $phono = $data['phono'] ?? null;
    $horaInicio = $data['horaInicio'] ?? null;
    $horaFin = $data['horaFin'] ?? null;
    $fechaIngreso = $data['fechaIngreso'] ?? null;
    $estado = $data['estado'] ?? null;

    // Validación simple
    if (!$rut || !$nombres) {
        echo json_encode(["error" => "Faltan campos obligatorios"], $flags);
        exit;
    }

    // SQL
    $stmt = $conn->prepare("INSERT INTO Visita 
        (rut, nombres, destino, asunto, patente, estacionamiento, phono, horaInicio, horaFin, fechaIngreso, estado) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssssssi",
        $rut, $nombres, $destino, $asunto, $patente,
        $estacionamiento, $phono, $horaInicio, $horaFin,
        $fechaIngreso, $estado
    );

    if ($stmt->execute()) {
        echo json_encode(["message" => "Visita creada correctamente"], $flags);
    } else {
        echo json_encode(["error" => $stmt->error], $flags);
    }

    $stmt->close();
}
?>
