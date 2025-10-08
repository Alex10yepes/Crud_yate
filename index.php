<?php include 'conexion.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>CRUD de Yates</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #e9f0f8;
        margin: 0;
        padding: 20px;
        color: #333;
    }
    h1, h2 {
        color: #0a3d62;
        text-align: center;
    }
    .container {
        max-width: 900px;
        margin: 0 auto;
        background: #fff;
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    form {
        margin-bottom: 40px;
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
        margin-top: 5px;
        border: 1px solid #a2b1c6;
        border-radius: 5px;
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
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        padding: 12px 15px;
        border: 1px solid #d1d8e0;
        text-align: center;
    }
    th {
        background-color: #0a3d62;
        color: white;
        font-weight: 700;
    }
    tr:nth-child(even) {
        background-color: #f1f4f9;
    }
    a {
        color: #0a3d62;
        text-decoration: none;
        font-weight: 600;
    }
    a:hover {
        text-decoration: underline;
    }
    .actions a {
        margin: 0 8px;
    }
    @media (max-width: 600px) {
        .container {
            padding: 20px 15px;
        }
        table, thead, tbody, th, td, tr {
            display: block;
        }
        tr {
            margin-bottom: 20px;
        }
        th {
            display: none;
        }
        td {
            text-align: right;
            padding-left: 50%;
            position: relative;
        }
        td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            width: 45%;
            padding-left: 10px;
            font-weight: 700;
            text-align: left;
            color: #0a3d62;
        }
        .actions {
            text-align: center;
        }
    }
</style>
</head>
<body>

<div class="container">
    <h1>Gestión de Yates</h1>

    <h2>Registrar Nuevo Yate</h2>
    <form action="agregar.php" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="modelo">Modelo:</label>
        <input type="text" id="modelo" name="modelo">

        <label for="capacidad">Capacidad (personas):</label>
        <input type="number" id="capacidad" name="capacidad" min="1">

        <label for="precio">Precio (USD):</label>
        <input type="number" id="precio" name="precio" step="0.01" min="0">

        <input type="submit" value="Agregar Yate">
    </form>

    <h2>Lista de Yates</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Modelo</th>
                <th>Capacidad</th>
                <th>Precio (USD)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM yates ORDER BY id DESC");
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td data-label='ID'>{$row['id']}</td>";
                    echo "<td data-label='Nombre'>" . htmlspecialchars($row['nombre']) . "</td>";
                    echo "<td data-label='Modelo'>" . htmlspecialchars($row['modelo']) . "</td>";
                    echo "<td data-label='Capacidad'>{$row['capacidad']}</td>";
                    echo "<td data-label='Precio'>$" . number_format($row['precio'], 2) . "</td>";
                    echo "<td data-label='Acciones' class='actions'>
                        <a href='editar.php?id={$row['id']}'>Editar</a> |
                        <a href='eliminar.php?id={$row['id']}' onclick='return confirm(\"¿Seguro que deseas eliminar este yate?\");'>Eliminar</a>
                    </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No hay yates registrados.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
