<?php

    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $basedatos = "tareas_db";
    $puerto = 3307;

    //mysqli Conecta PHP con MySQL
    $conexion = new mysqli($servidor, $usuario, $password, $basedatos, $puerto);
    if ($conexion->connect_error) {
        die("Error de conexion". $conexion->connect_error);
    }
    echo "<script>console.log('Conexion Exitosa')</script>";


?>