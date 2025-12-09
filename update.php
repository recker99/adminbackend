<?php
include 'db.php';
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) { echo json_encode(["error" => "JSON inválido"]); exit; }

    $id = $data['id_visita'] ?? null;

    if (!$id) {
        echo json_encode(["error" => "id_visita es requerido"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE Visita SET
        rut=?, nombres=?, destino=?, asunto=?, patente=?, estacionamiento=?,
        phono=?, horaInicio=?, horaFin=?, fechaIngreso=?, estado=?
        WHERE id_visita=?");

    $stmt->bind_param(
        "ssssssssssii",
        $data['rut'], $data['nombres'], $data['destino'], $data['asunto'],
        $data['patente'], $data['estacionamiento'], $data['phono'],
        $data['horaInicio'], $data['horaFin'], $data['fechaIngreso'],
        $data['estado'], $id
    );

    echo $stmt->execute() ?
        json_encode(["message" => "Visita actualizada"]) :
        json_encode(["error" => $stmt->error]);

    $stmt->close();
}
?>
