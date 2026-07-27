<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro de Productos</title>
    <script src="js/validaciones.js"></script>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <h2>Registro de Productos</h2>
    <form action="insertar_producto.php" method="post" onsubmit="return validarProducto();">

        <label>Nombre</label><br>
        <input type="text" name="nombre" id="nombre">
        <br><br>
        <label>Descripción</label><br>
        <input type="text" name="descripcion" id="descripcion">
        <br><br>
        <label>Precio</label><br>
        <input type="number" name="precio" id="precio">
        <br><br>
        <label>Stock</label><br>
        <input type="number" name="stock" id="stock">
        <br><br>
        <input type="submit" value="Guardar Producto">

    </form>

</body>
</html>