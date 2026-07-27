<?php

include("conexion.php");

$nombre = $_POST["nombre"];
$descripcion = $_POST["descripcion"];
$precio = $_POST["precio"];
$stock = $_POST["stock"];

$sql = "INSERT INTO PRODUCTO(nombre,descripcion,precio,stock)

VALUES('$nombre','$descripcion','$precio','$stock')";

if ($conexion->query($sql)) {

    header("Location: mostrar_productos.php");
    exit();
} else {

    echo "Error al registrar el producto.";
}

$conexion->close();
