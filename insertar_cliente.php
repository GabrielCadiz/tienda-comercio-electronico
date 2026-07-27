<?php

include("conexion.php");

$nombre = $_POST["nombre"];
$email = $_POST["email"];
$direccion = $_POST["direccion"];

$sql = "INSERT INTO CLIENTE(nombre,email,direccion)
VALUES('$nombre','$email','$direccion')";

if ($conexion->query($sql) == TRUE) {

    header("Location: mostrar_clientes.php");
    exit();
} else {

    echo "Error al registrar el cliente.";
}

$conexion->close();
