<?php
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");
echo "<br><center>";

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

if (!isset($_POST['id_producto']) || empty($_POST['id_producto'])) {
    die('Error: No se recibió el ID del producto.');
}

$id_producto = $_POST['id_producto'];

$sql = "DELETE FROM almacen WHERE id_producto = '$id_producto'";
if (!mysqli_query($con, $sql)) {
    die('Error: ' . mysqli_error($con));
}

echo "Producto borrado del almacén<br><br>";
echo "<a href='borrar_almacen.html'>Regresar</a>";

mysqli_close($con);
?>
