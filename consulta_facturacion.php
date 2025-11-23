<html>
<head>
    <title>Consulta Facturación</title>
    <meta charset="utf-8"/>
    <link rel="stylesheet" type="text/css" href="CSS.css">
</head>
<body>

<!-- Menú horizontal -->
<ul class="menu">
    <li><a href="menu.html">Inicio</a></li>
    <li><a href="inserta_facturación.html">Insertar</a></li>
    <li><a href="marco_borra_facturacion.html">Borrar</a></li>
</ul>

<?php
$con = mysqli_connect("localhost","root","","Mariscos_5L3");
if (!$con) {
    die('No se estableció la conexión: '.mysqli_connect_error());
}

$resultado = mysqli_query($con, "SELECT * FROM facturación");

echo "<h1>Consulta de Facturación</h1>";
echo "<table border='1'>
        <tr>
            <th>ID Factura</th>
            <th>ID Cliente</th>
            <th>Fecha Emisión</th>
            <th>Total Factura</th>
        </tr>";

while ($row = mysqli_fetch_array($resultado)) {
    echo "<tr>
            <td>".$row['id_factura']."</td>
            <td>".$row['id_cliente']."</td>
            <td>".$row['fecha_emision']."</td>
            <td>".$row['total_factura']."</td>
          </tr>";
}
echo "</table>";

echo "<br>Registros: ".mysqli_num_rows($resultado);
mysqli_close($con);
?>
</body>
</html>
