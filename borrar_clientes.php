<?php
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");
echo "<br><center>";

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

// Validar que se recibió el dato
if (!isset($_POST['id_cliente']) || empty($_POST['id_cliente'])) {
    die('Error: No se recibió el ID del cliente.');
}

$id_cliente = $_POST['id_cliente'];

// Ejecutar la eliminación
$sql = "DELETE FROM clientes WHERE id_cliente = '$id_cliente'";
if (!mysqli_query($con, $sql)) {
    die('Error: ' . mysqli_error($con));
}

echo "Registro borrado<br><br>";
echo "<a href='borrar_clientes.html'>Regresar</a>";

mysqli_close($con);
?>

