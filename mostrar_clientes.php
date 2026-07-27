<?php

include("conexion.php");

$sql = "SELECT * FROM CLIENTE";

$resultado = $conexion->query($sql);

echo "<h2>Listado de Clientes</h2>";

while ($fila = $resultado->fetch_assoc()) {

    echo "ID: " . $fila["id_cliente"] . "<br>";
    echo "Nombre: " . $fila["nombre"] . "<br>";
    echo "Correo: " . $fila["email"] . "<br>";
    echo "Dirección: " . $fila["direccion"] . "<hr>";
}
