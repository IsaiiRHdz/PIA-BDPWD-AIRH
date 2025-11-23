<?php
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");
echo "<br><center>";

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

if (!isset($_POST['id_proveedor']) || empty($_POST['id_proveedor'])) {
    die('Error: No se recibió el ID del proveedor.');
}

$id_proveedor = $_POST['id_proveedor'];

$sql = "DELETE FROM proveedores WHERE id_proveedor = '$id_proveedor'";
if (!mysqli_query($con, $sql)) {
    die('Error: ' . mysqli_error($con));
}

echo "Proveedor borrado<br><br>";
echo "<a href='borrar_proveedores.html'>Regresar</a>";

mysqli_close($con);
?>
