<?php
$con = mysqli_connect("localhost", "root", "", "Mariscos_5L3");
if (!$con) 
    {
    die('No se estableció la conexión con el servidor:' . mysqli_error());
    } 
else {
    echo "Conexión exitosa";
}

mysqli_close($con);
?>