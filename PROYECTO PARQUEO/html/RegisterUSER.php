<?php

include 'conexionDB.php';

// Valida que existe el name 'register' en el submit del form
if (isset($_POST["register"])) {

    // Captura cada campo del form
    $username = mysqli_real_escape_string($conexion, $_POST["username"]);
    $email = mysqli_real_escape_string($conexion, $_POST["email"]);
    $fechaNacimiento = mysqli_real_escape_string($conexion, $_POST["fechaNacimiento"]);
    $identificacion = mysqli_real_escape_string($conexion, $_POST["identificacion"]);
    $carnet = mysqli_real_escape_string($conexion, $_POST["carne"]);
    $rol = mysqli_real_escape_string($conexion, $_POST["rol"]);

    // Construcción de la consulta
     $query = "INSERT INTO usuario (`NOMBRE`, `CORREO ELECTRONICO`, `FECHA NACIMIENTO`, `IDENTIFICACION`, `CARNÉ`, `ROL`, `PASSWORD`)
    VALUES ('$username' , '$email' , '$fechaNacimiento' , '$identificacion', '$carnet', '$rol', 'Ulacit123')";


    //selecciona la base de datos y el siguiente parametro hace la consulta
    $ejecutar = mysqli_query($conexion, $query);
    
    if ($ejecutar) {
        echo '<script>
                alert("Usuario almacenado exitosamente");
                window.location = "OpcionesADMIN.html";
              </script>';
    } else {
        echo "Error al almacenar los datos: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
}

?>
