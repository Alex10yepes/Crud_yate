<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id']) && is_numeric($_POST['id'])) {
        $id = intval($_POST['id']);
        $nombre = $conn->real_escape_string($_POST['nombre']);
        $modelo = $conn->real_escape_string($_POST['modelo']);
        $capacidad = intval($_POST['capacidad']);
        $precio = floatval($_POST['precio']);

        $sql = "UPDATE yates SET 
                    nombre = '$nombre',
                    modelo = '$modelo',
                    capacidad = $capacidad,
                    precio = $precio
                WHERE id = $id";

        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
            exit;
        } else {
            echo "<div style='font-family: Arial; padding: 20px; background-color: #ffdddd; color: #d8000c; border: 1px solid #d8000c; max-width: 400px; margin: 40px auto; border-radius: 6px;'>Error al actualizar: " . htmlspecialchars($conn->error) . "</div>";
            echo '<p style="text-align:center;"><a href="editar.php?id='.$id.'">Volver</a></p>';
        }
    } else {
        echo "<div style='font-family: Arial; padding: 20px; background-color: #ffdddd; color: #d8000c; border: 1px solid #d8000c; max-width: 400px; margin: 40px auto; border-radius: 6px;'>ID inválido.</div>";
        echo '<p style="text-align:center;"><a href="index.php">Volver a la lista</a></p>';
    }
} else {
    echo "<div style='font-family: Arial; padding: 20px; background-color: #ffdddd; color: #d8000c; border: 1px solid #d8000c; max-width: 400px; margin: 40px auto; border-radius: 6px;'>Método de solicitud no válido.</div>";
    echo '<p style="text-align:center;"><a href="index.php">Volver a la lista</a></p>';
}
?>
