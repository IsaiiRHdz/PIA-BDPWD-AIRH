<html>
<head>
    <title>Consulta Almacén</title>
    <meta charset="utf-8"/>
    <link rel="stylesheet" type="text/css" href="CSS.css">
</head>
<body>

<!-- Menú horizontal -->
<ul class="menu">
    <li><a href="menu.html">Inicio</a></li>
    <li><a href="inserta_almacén.html">Insertar</a></li>
    <li><a href="marco_borra_almacen.html">Borrar</a></li>
</ul>

<?php
$con = mysqli_connect("localhost","root","","Mariscos_5L3");
if (!$con) {
    die('No se estableció la conexión: '.mysqli_connect_error());
}

$resultado = mysqli_query($con, "SELECT * FROM almacén");

echo "<h1>Consulta de Almacén</h1>";
echo "<table border='1'>
        <tr>
            <th>ID Almacén</th>
            <th>Nombre Almacén</th>
            <th>Capacidad Máx</th>
            <th>ID Producto</th>
        </tr>";

while ($row = mysqli_fetch_array($resultado)) {
    echo "<tr>
            <td>".$row['id_almacen']."</td>
            <td>".$row['nombre_almacen']."</td>
            <td>".$row['capacidad_max']."</td>
            <td>".$row['id_producto']."</td>
          </tr>";
}
echo "</table>";

echo "<br>Registros: ".mysqli_num_rows($resultado);
mysqli_close($con);
?>
</body>
</html>
