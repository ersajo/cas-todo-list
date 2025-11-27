<?php
$conn = new PDO('mysql:host=localhost:3306;dbname=aplicacion', 'root', '');

$id = $_POST["id"] ?? 0;
$estado = $_POST["estado"] ?? 0;

$sql = "UPDATE tareas SET completado=? WHERE id=?";
$sentencia = $conn->prepare($sql);

if ($sentencia->execute([$estado, $id])) {
    echo "ok";
} else {
    echo "error";
}
