<?php
// Conexión a la base de datos Mariscos_5L3
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

// Validar que se recibieron todos los datos
if (
    !isset($_POST['id_cliente']) || empty($_POST['id_cliente']) ||
    !isset($_POST['nombre']) || empty($_POST['nombre']) ||
    !isset($_POST['telefono']) || empty($_POST['telefono']) ||
    !isset($_POST['direccion']) || empty($_POST['direccion'])
) {
    die('Error: Faltan datos del formulario.');
}

// Capturar los datos
$id_cliente = $_POST['id_cliente'];
$nombre     = $_POST['nombre'];
$telefono   = $_POST['telefono'];
$direccion  = $_POST['direccion'];

// Ejecutar el INSERT
$sql = "INSERT INTO clientes (id_cliente, nombre, telefono, direccion)
        VALUES ('$id_cliente', '$nombre', '$telefono', '$direccion')";

if (!mysqli_query($con, $sql)) {
    die('Error al insertar: ' . mysqli_error($con));
}

echo "<center>";
echo "1 registro agregado<br>";
echo "<a href='consulta_clientes.php'>Ver registros</a>";

mysqli_close($con);
?>
