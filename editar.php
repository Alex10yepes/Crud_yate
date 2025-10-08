<?php
include 'conexion.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM yates WHERE id = $id");
if (!$result || $result->num_rows == 0) {
    die("Yate no encontrado");
}
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Editar Yate</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #e9f0f8;
        padding: 20px;
        color: #333;
    }
    .container {
        max-width: 450px;
        margin: 30px auto;
        background: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #0a3d62;
        margin-bottom: 20px;
    }
    label {
        display: block;
        margin-top: 15px;
        font-weight: 600;
        color: #0a3d62;
    }
    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 10px 12px;
        margin-top: 6px;
        border: 1px solid #a2b1c6;
        border-radius: 6px;
        font-size: 15px;
        transition: border-color 0.3s;
    }
    input[type="text"]:focus,
    input[type="number"]:focus {
        border-color: #0a3d62;
        outline: none;
    }
    input[type="submit"] {
        margin-top: 25px;
        background-color: #0a3d62;
        color: white;
        border: none;
        padding: 14px;
        width: 100%;
        font-size: 18px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        font-weight: 700;
    }
    input[type="submit"]:hover {
        background-color: #063852;
    }
    a.back-link {
        display: block;
        margin-top: 20px;
        text-align: center;
        color: #0a3d62;
        text-decoration: none;
        font-weight: 600;
    }
    a.back-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Editar Yate</h2>
    <form action="guardar.php" method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">
        
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" required>

        <label for="modelo">Modelo:</label>
        <input type="text" id="modelo" name="modelo" value="<?= htmlspecialchars($row['modelo']) ?>">

        <label for="capacidad">Capacidad (personas):</label>
        <input type="number" id="capacidad" name="capacidad" value="<?= htmlspecialchars($row['capacidad']) ?>">

        <label for="precio">Precio (USD):</label>
        <input type="number" step="0.01" id="precio" name="precio" value="<?= htmlspecialchars($row['precio']) ?>">

        <input type="submit" value="Guardar Cambios">
    </form>
    <a href="index.php" class="back-link">&larr; Volver a la lista</a>
</div>

</body>
</html>
