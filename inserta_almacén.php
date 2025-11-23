<?php
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

if (
    empty($_POST['id_producto']) || empty($_POST['nombre']) ||
    empty($_POST['cantidad']) || empty($_POST['unidad'])
) {
    die('Error: Faltan datos del formulario.');
}

$id_producto = $_POST['id_producto'];
$nombre      = $_POST['nombre'];
$cantidad    = $_POST['cantidad'];
$unidad      = $_POST['unidad'];

$sql = "INSERT INTO almacen (id_producto, nombre, cantidad, unidad)
        VALUES ('$id_producto', '$nombre', '$cantidad', '$unidad')";

if (!mysqli_query($con, $sql)) {
    die('Error al insertar: ' . mysqli_error($con));
}

echo "<center>Producto agregado al almacén<br>";
echo "<a href='consulta_almacen.php'>Ver registros</a>";

mysqli_close($con);
?>
