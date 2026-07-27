<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro Clientes</title>
    <script src="js/validaciones.js"></script>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <h2>Registro de Clientes</h2>
    <form action="insertar_cliente.php" method="post" onsubmit="return validarCliente();">

        <label>Nombre</label><br>
        <input type="text" name="nombre" id="nombre">
        <br><br>
        <label>Correo electrónico</label><br>
        <input type="email" name="email" id="email">
        <br><br>
        <label>Dirección</label><br>
        <input type="text" name="direccion" id="direccion">
        <br><br>
        <input type="submit" value="Guardar Cliente">

    </form>

</body>
</html>