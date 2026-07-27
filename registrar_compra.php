<?php

include("conexion.php");

$id_producto = $_POST["id_producto"];
$id_cliente = $_POST["id_cliente"];
$cantidad = $_POST["cantidad"];
$total = $_POST["total"];
$fecha = $_POST["fecha"];

/* Verificar stock disponible */

$consulta = "SELECT stock FROM PRODUCTO WHERE id_producto=$id_producto";

$resultado = $conexion->query($consulta);

$fila = $resultado->fetch_assoc();

if ($fila["stock"] < $cantidad) {

    die("No existe stock suficiente para realizar la compra.");
}

/* Registrar compra */

$sql = "INSERT INTO COMPRA(cantidad,total,fecha,id_producto,id_cliente)

VALUES('$cantidad','$total','$fecha','$id_producto','$id_cliente')";

if ($conexion->query($sql) == TRUE) {

    $conexion->query("UPDATE PRODUCTO
SET stock = stock - $cantidad
WHERE id_producto = $id_producto");

    header("Location: mostrar_compras.php");
    exit();
} else {

    echo "Error al registrar la compra.";
}

$conexion->close();
