<?php
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

if (
    empty($_POST['id_proveedor']) || empty($_POST['nombre']) ||
    empty($_POST['telefono']) || empty($_POST['empresa'])
) {
    die('Error: Faltan datos del formulario.');
}

$id_proveedor = $_POST['id_proveedor'];
$nombre       = $_POST['nombre'];
$telefono     = $_POST['telefono'];
$empresa      = $_POST['empresa'];

$sql = "INSERT INTO proveedores (id_proveedor, nombre, telefono, empresa)
        VALUES ('$id_proveedor', '$nombre', '$telefono', '$empresa')";

if (!mysqli_query($con, $sql)) {
    die('Error al insertar: ' . mysqli_error($con));
}

echo "<center>Proveedor agregado<br>";
echo "<a href='consulta_proveedores.php'>Ver registros</a>";

mysqli_close($con);
?>
