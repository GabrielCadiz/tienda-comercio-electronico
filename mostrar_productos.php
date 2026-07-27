<?php

include("conexion.php");

$sql = "SELECT * FROM PRODUCTO";

$resultado = $conexion->query($sql);

echo "<h2>Listado de Productos</h2>";

while ($fila = $resultado->fetch_assoc()) {

    echo "ID: " . $fila["id_producto"] . "<br>";
    echo "Nombre: " . $fila["nombre"] . "<br>";
    echo "Descripción: " . $fila["descripcion"] . "<br>";
    echo "Precio: $" . $fila["precio"] . "<br>";
    echo "Stock: " . $fila["stock"] . "<hr>";
}
