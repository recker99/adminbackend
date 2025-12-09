<?php
include 'db.php';
header("Content-Type: application/json; charset=UTF-8");

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(["error" => "ID requerido"]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM Visita WHERE id_visita = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode($data);
$stmt->close();
?>
