<?php
include 'db.php';

$id = $_POST['id_visita'] ?? null;

if (!$id) {
    die("ID requerido");
}

$stmt = $conn->prepare("DELETE FROM Visita WHERE id_visita = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Visita eliminada correctamente";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
?>
