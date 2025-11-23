<meta charset="utf-8">
<html>
<head>
    <title>Consultar Clientes</title>
    <link rel="stylesheet" type="text/css" href="CSS.css">
    <style type="text/css"></style>
</head>
<body>

<!-- Menú horizontal -->
<ul class="menu">
    <li><a href="menu.html">Inicio</a></li>
    <li><a href="inserta_clientes.html">Insertar</a></li>
    <li><a href="marco_borra_clientes.html">Borrar</a></li>
    <li><a href="actualizar_clientes.php">Actualizar</a></li>
</ul>

<?php
// Conexión a la base de datos Mariscos_5L3
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");

if (!$con) {
    die('No se estableció la conexión con el servidor: ' . mysqli_connect_error());
}

// Consulta a la tabla clientes
$resultado = mysqli_query($con, "SELECT * FROM clientes");

if ($resultado === FALSE) {
    echo "Fallo en la consulta";
    die(mysqli_error($con));
}

echo "<center><font face='Arial'>";
echo "<a href='consulta_clientes.php'>Actualizar tabla</a>";
echo "<h1>Consulta de la tabla Clientes</h1>";
echo "<table border='1'>
        <tr>
            <th>ID Cliente</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Dirección</th>
        </tr>";

// Mostrar resultados
while ($row = mysqli_fetch_array($resultado)) {
    echo "<tr>";
    echo "<td align=center>" . $row['id_cliente'] . "</td>";
    echo "<td>" . $row['nombre'] . "</td>";
    echo "<td>" . $row['telefono'] . "</td>";
    echo "<td>" . $row['direccion'] . "</td>";
    echo "</tr>";
}

echo "</table>";

// Número de registros
$registros = mysqli_num_rows($resultado);
echo "<br>Registros: " . $registros;

mysqli_close($con);
?>
</body>
</html>
