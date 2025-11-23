<html>
<head>
    <title>Consulta Proveedores</title>
    <meta charset="utf-8"/>
    <link rel="stylesheet" type="text/css" href="CSS.css">
</head>
<body>

<!-- Menú horizontal -->
<ul class="menu">
    <li><a href="menu.html">Inicio</a></li>
    <li><a href="inserta_proveedores.html">Insertar</a></li>
    <li><a href="marco_borra_proveedores.html">Borrar</a></li>
</ul>

<?php
$con = mysqli_connect("localhost","root","","Mariscos_5L3");
if (!$con) {
    die('No se estableció la conexión: '.mysqli_connect_error());
}

$resultado = mysqli_query($con, "SELECT * FROM proveedores");

echo "<h1>Consulta de Proveedores</h1>";
echo "<table border='1'>
        <tr>
            <th>ID Proveedor</th>
            <th>Nombre Empresa</th>
            <th>Contacto Principal</th>
            <th>Email</th>
        </tr>";

while ($row = mysqli_fetch_array($resultado)) {
    echo "<tr>
            <td>".$row['id_proveedor']."</td>
            <td>".$row['nombre_empresa']."</td>
            <td>".$row['contacto_principal']."</td>
            <td>".$row['email']."</td>
          </tr>";
}
echo "</table>";

echo "<br>Registros: ".mysqli_num_rows($resultado);
mysqli_close($con);
?>
</body>
</html>

