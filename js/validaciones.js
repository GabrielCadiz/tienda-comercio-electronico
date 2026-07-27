function validarProducto() {

    let nombre = document.getElementById("nombre").value;
    let descripcion = document.getElementById("descripcion").value;
    let precio = document.getElementById("precio").value;
    let stock = document.getElementById("stock").value;

    if (nombre == "" || descripcion == "" || precio == "" || stock == "") {
        alert("Debe completar todos los campos.");
        return false;
    }

    if (precio <= 0) {
        alert("Ingrese un precio válido.");
        return false;
    }

    if (stock < 0) {
        alert("El stock no puede ser negativo.");
        return false;
    }

    return true;
}

function validarCliente() {

    let nombre = document.getElementById("nombre").value;
    let email = document.getElementById("email").value;
    let direccion = document.getElementById("direccion").value;

    if (nombre == "" || email == "" || direccion == "") {
        alert("Debe completar todos los campos.");
        return false;
    }

    return true;
}