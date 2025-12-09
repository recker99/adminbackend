<?php
include 'db.php';

// siempre antes de usar la conexión
$conn->set_charset("utf8mb4");

header("Content-Type: application/json; charset=UTF-8");

// consulta
$sql = "SELECT * FROM visita ORDER BY id_visita DESC";
$result = $conn->query($sql);

// arreglo
$visitas = [];
while ($row = $result->fetch_assoc()) {
    $visitas[] = $row;
}

// salida JSON en UTF8
echo json_encode($visitas, JSON_UNESCAPED_UNICODE);
?>

