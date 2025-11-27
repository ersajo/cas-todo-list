<?php
$conn = new PDO('mysql:host=localhost:3306;dbname=aplicacion', 'root', '');

$id = $_POST["id"] ?? 0;

$sql = "DELETE FROM tareas WHERE id=?";
$sentencia = $conn->prepare($sql);

if ($sentencia->execute([$id])) {
    echo "ok";
} else {
    echo "error";
}
