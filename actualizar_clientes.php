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

$resultado = mysqli_query($con,"SELECT * FROM clientes");

if($resultado === FALSE) {
    echo "Fallo en la consulta";
    die(mysqli_error($con));
}

echo "<center>";
echo "<h1>Actualizar Clientes</h1>";
echo "<table border='1'>
        <tr>
            <th>ID Cliente</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Dirección</th>
        </tr>";

while($row = mysqli_fetch_array($resultado)) {
    echo "<tr>";
    echo "<td>" .$row['id_cliente'] ."</td>";
    echo "<td>" .$row['nombre'] ."</td>";
    echo "<td>" .$row['telefono'] ."</td>";
    echo "<td>" .$row['direccion'] ."</td>";
    echo "</tr>";
}

echo "</table>";

$registros = mysqli_num_rows($resultado);
echo "<br>El número de registros es: " .$registros;

mysqli_close($con);
?>

<h3>Escribe el ID del cliente a editar</h3>
<form action="actualizar2_clientes.php" method="post">
    ID Cliente: <input type="text" name="id_cliente" required />
    <input type="submit" value="Editar" />
</form>
</center>
</body>
</html>
