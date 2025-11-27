<?php
$conn = new PDO('mysql:host=localhost:3306;dbname=aplicacion', 'root', '');

$tarea = $_POST["tarea"] ?? "";

if ($tarea == "") {
    echo "error";
    exit;
}

$sql = "INSERT INTO tareas (tarea, completado) VALUES (?, 0)";
$sentencia = $conn->prepare($sql);

if ($sentencia->execute([$tarea])) {
    echo json_encode([
        "id" => $conn->lastInsertId(),
        "tarea" => $tarea,
        "completado" => 0
    ]);
} else {
    echo "error";
}
