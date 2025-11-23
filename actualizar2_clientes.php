<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="css.css">
    <meta charset="utf-8"/>
    <style type="text/css"></style>
</head>
<body>
<?php
// Conexión a la base de datos Mariscos_5L3
$con = mysqli_connect("localhost","root","","Mariscos_5L3");

if (!$con) {
    die("Fallo en la conexión: " . mysqli_connect_error());
}

// Validar que se recibió el ID del cliente
if (!isset($_POST['id_cliente']) || empty($_POST['id_cliente'])) {
    die("<center><h3>Error: No se recibió el ID del cliente.</h3></center>");
}

$id_cliente = $_POST['id_cliente'];

// Consulta segura
$resultado = mysqli_query($con, "SELECT * FROM clientes WHERE id_cliente = '$id_cliente'");

if ($resultado === FALSE) {
    echo "Fallo en la consulta";
    die(mysqli_error($con));
}

echo "<center>";
echo "<form action='actualizar3_clientes.php' method='POST'>";
echo "<h1>Editar Cliente</h1>";
echo "<table border='0'>";

while ($row = mysqli_fetch_array($resultado)) {
    echo "<tr>";
    echo "<td>ID Cliente:</td>";
    echo "<td><input type='text' name='id_cliente' value='".$row['id_cliente']."' readonly></td></tr>";

    echo "<tr>";
    echo "<td>Nombre:</td>";
    echo "<td><input type='text' name='nombre' value='".$row['nombre']."'></td></tr>";

    echo "<tr>";
    echo "<td>Teléfono:</td>";
    echo "<td><input type='text' name='telefono' value='".$row['telefono']."'></td></tr>";

    echo "<tr>";
    echo "<td>Dirección:</td>";
    echo "<td><input type='text' name='direccion' value='".$row['direccion']."'></td></tr>";
}

echo "</table>";
mysqli_close($con);

echo "<input type='submit' value='Actualizar Cliente'/>";
echo "</form>";
?>
</center>
</body>
</html>

