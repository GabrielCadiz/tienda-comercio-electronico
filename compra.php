<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <title>Registrar Compra</title>

    <script>
        function validarCompra() {

            let cantidad = document.getElementById("cantidad").value;
            let total = document.getElementById("total").value;
            let fecha = document.getElementById("fecha").value;

            if (cantidad == "" || total == "" || fecha == "") {
                alert("Debe completar todos los campos.");
                return false;
            }

            if (cantidad <= 0) {
                alert("La cantidad debe ser mayor que cero.");
                return false;
            }

            if (total <= 0) {
                alert("El total debe ser mayor que cero.");
                return false;
            }

            return true;
        }
    </script>
</head>

<body>

    <h2>Registro de Compras</h2>
    <form action="registrar_compra.php" method="post" onsubmit="return validarCompra();">

        <label>Producto</label><br>

        <select name="id_producto">
            <?php

            $sql = "SELECT id_producto,nombre FROM PRODUCTO";

            $resultado = $conexion->query($sql);

            while ($fila = $resultado->fetch_assoc()) {

                echo "<option value='" . $fila["id_producto"] . "'>" . $fila["nombre"] . "</option>";
            }

            ?>
        </select><br><br>

        <label>Cliente</label><br>

        <select name="id_cliente">
            <?php

            $sql = "SELECT id_cliente,nombre FROM CLIENTE";

            $resultado = $conexion->query($sql);

            while ($fila = $resultado->fetch_assoc()) {

                echo "<option value='" . $fila["id_cliente"] . "'>" . $fila["nombre"] . "</option>";
            }

            ?>
        </select><br><br>

        <label>Cantidad</label><br>
        <input type="number" name="cantidad" id="cantidad"><br><br>

        <label>Total</label><br>
        <input type="number" name="total" id="total"><br><br>

        <label>Fecha</label><br>
        <input type="date" name="fecha" id="fecha"><br><br>

        <input type="submit" value="Registrar Compra">

    </form>
</body>
</html>