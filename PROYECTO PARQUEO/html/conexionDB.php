<?php

    $server = "localhost";
    $user = "root";
    $dataBase = "parqueo";

    $conexion = mysqli_connect($server ,  $user,  "",  $dataBase);
    if ($conexion) {
        # code..
        echo "conectado exitosamente a la base de datos ";
    }
    else{
        echo "fallo al intentar conectarse a la base de datos ";

    }



?>
