<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$fecha = $_POST['fecha'];
$horario = $_POST['horario'];
$comensales = $_POST['comensales'];
$color = $_POST['color'];
$demandas = $_POST['demandas'];

$sql = "INSERT INTO reservas 
(nombre, correo, telefono, fecha, horario, comensales, color, demandas)
VALUES 
('$nombre','$correo','$telefono','$fecha','$horario','$comensales','$color','$demandas')";

if ($conexion->query($sql) === TRUE) {
    echo "<h2>Reserva guardada correctamente</h2>";
    echo "<a href='index.php'>Regresar</a>";
} else {
    echo "Error: " . $conexion->error;
}

$conexion->close();
?>