<?php
    //conexion con mysqli
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "curso";
    $conexion = mysqli_connect($servidor, $usuario, $password, $bd);

    $nombre = "Edwin";
    $email = "winalonso488@gmail.com";

    $sql = "INSERT INTO t_amigos (nombre, email) VALUES  ('$nombre', '$email')";

    if (mysqli_query ($conexion, $sql)) {
        echo "Usuario agregado con exito";
    } else {
        echo "El usuario no se agrego" . mysqli_error($conexion);
    }

    mysqli_close($conexion);   // se cierra la conexion
?>