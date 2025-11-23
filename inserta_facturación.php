<?php
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

if (
    empty($_POST['id_factura']) || empty($_POST['fecha']) ||
    empty($_POST['monto']) || empty($_POST['id_cliente'])
) {
    die('Error: Faltan datos del formulario.');
}

$id_factura = $_POST['id_factura'];
$fecha      = $_POST['fecha'];
$monto      = $_POST['monto'];
$id_cliente = $_POST['id_cliente'];

$sql = "INSERT INTO facturacion (id_factura, fecha, monto, id_cliente)
        VALUES ('$id_factura', '$fecha', '$monto', '$id_cliente')";

if (!mysqli_query($con, $sql)) {
    die('Error al insertar: ' . mysqli_error($con));
}

echo "<center>Factura registrada<br>";
echo "<a href='consulta_facturacion.php'>Ver registros</a>";

mysqli_close($con);
?>
