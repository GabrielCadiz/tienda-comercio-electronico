<?php

include("conexion.php");

$sql = "SELECT
CLIENTE.nombre,
COUNT(COMPRA.id_compra) AS total_compras

FROM CLIENTE

INNER JOIN COMPRA

ON CLIENTE.id_cliente=COMPRA.id_cliente

GROUP BY CLIENTE.nombre

HAVING COUNT(COMPRA.id_compra)>2";

$resultado = $conexion->query($sql);

echo "<h2>Clientes con más de dos compras</h2>";

echo "<table border='1' cellpadding='8'>";

echo "<tr>";

echo "<th>Cliente</th>";

echo "<th>Total de compras</th>";

echo "</tr>";

while ($fila = $resultado->fetch_assoc()) {

    echo "<tr>";

    echo "<td>" . $fila["nombre"] . "</td>";

    echo "<td>" . $fila["total_compras"] . "</td>";

    echo "</tr>";
}

echo "</table>";

$conexion->close();
