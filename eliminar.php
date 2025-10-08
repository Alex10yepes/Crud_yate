<?php
include 'conexion.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM yates WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div style='font-family: Arial; padding: 20px; background-color: #ffdddd; color: #d8000c; border: 1px solid #d8000c; max-width: 400px; margin: 40px auto; border-radius: 6px;'>Error al eliminar: " . htmlspecialchars($conn->error) . "</div>";
        echo '<p style="text-align:center;"><a href="index.php">Volver</a></p>';
    }
} else {
    header("Location: index.php");
    exit;
}
?>
