<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $modelo = $conn->real_escape_string($_POST['modelo']);
    $capacidad = intval($_POST['capacidad']);
    $precio = floatval($_POST['precio']);

    $sql = "INSERT INTO yates (nombre, modelo, capacidad, precio) VALUES ('$nombre', '$modelo', $capacidad, $precio)";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div style='font-family: Arial; padding: 20px; background-color: #ffdddd; color: #d8000c; border: 1px solid #d8000c; max-width: 400px; margin: 40px auto; border-radius: 6px;'>Error al agregar: " . htmlspecialchars($conn->error) . "</div>";
        echo '<p style="text-align:center;"><a href="index.php">Volver</a></p>';
    }
} else {
    header("Location: index.php");
    exit;
}
?>
