<?php
// Conexión a la base de datos Mariscos_5L3
$con = mysqli_connect("localhost","root","","Mariscos_5L3");

if(!$con) {
    echo "Fallo en la conexión";
    die(mysqli_connect_error());
}

// Variables recibidas del formulario
$ID       = $_POST['id_cliente'];
$NOMBRE   = $_POST['nombre'];
$TELEFONO = $_POST['telefono'];
$DIRECCION= $_POST['direccion'];

// Actualizar registro en la tabla clientes
mysqli_query($con,"UPDATE clientes 
                   SET id_cliente='$ID', 
                       nombre='$NOMBRE', 
                       telefono='$TELEFONO', 
                       direccion='$DIRECCION' 
                   WHERE id_cliente='$ID'");

// Redirigir al listado de clientes
header("Location:actualizar_clientes.php");

mysqli_close($con);
?>
