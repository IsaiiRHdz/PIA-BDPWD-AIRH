<?php
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");
echo "<br><center>";

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

if (!isset($_POST['id_factura']) || empty($_POST['id_factura'])) {
    die('Error: No se recibió el ID de la factura.');
}

$id_factura = $_POST['id_factura'];

$sql = "DELETE FROM facturacion WHERE id_factura = '$id_factura'";
if (!mysqli_query($con, $sql)) {
    die('Error: ' . mysqli_error($con));
}

echo "Factura borrada<br><br>";
echo "<a href='borrar_facturacion.html'>Regresar</a>";

mysqli_close($con);
?>
