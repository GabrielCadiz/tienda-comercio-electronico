<?php

include("conexion.php");

$sql = "SELECT * FROM COMPRA";

$resultado = $conexion->query($sql);

echo "<h2>Listado de Compras</h2>";

while ($fila = $resultado->fetch_assoc()) {

    echo "ID Compra: " . $fila["id_compra"] . "<br>";
    echo "Producto: " . $fila["id_producto"] . "<br>";
    echo "Cliente: " . $fila["id_cliente"] . "<br>";
    echo "Cantidad: " . $fila["cantidad"] . "<br>";
    echo "Total: $" . $fila["total"] . "<br>";
    echo "Fecha: " . $fila["fecha"] . "<hr>";
    echo "Estado: " . $fila["estado"] . "<hr>";
}
