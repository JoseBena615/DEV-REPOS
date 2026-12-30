<?php
    include 'conexionDB.php';

    if (isset($_POST["register"])) {

        // Captura cada campo del form
        $id = mysqli_real_escape_string($conexion, $_POST["id"]);
        $username = mysqli_real_escape_string($conexion, $_POST["username"]);
        $email = mysqli_real_escape_string($conexion, $_POST["email"]);
        $fechaNacimiento = mysqli_real_escape_string($conexion, $_POST["fechaNacimiento"]);
        $identificacion = mysqli_real_escape_string($conexion, $_POST["identificacion"]);
        $carnet = mysqli_real_escape_string($conexion, $_POST["carne"]);
        $rol = mysqli_real_escape_string($conexion, $_POST["rol"]);
    
        // Construcción de la consulta
        $query_update = "UPDATE usuario 
        SET NOMBRE = '$username', `CORREO ELECTRONICO` = '$email', 
            `FECHA NACIMIENTO` = '$fechaNacimiento', IDENTIFICACION = '$identificacion', 
            CARNÉ = '$carnet', `ROL` = '$rol'
        WHERE ID = '$id'";

    
    
        //selecciona la base de datos y el siguiente parametro hace la consulta
        $ejecutar = mysqli_query($conexion, $query_update);
        
        if ($ejecutar) {
            echo '<script>
                    alert("Usuario almacenado exitosamente");
                    window.location = "tablaUsuarios.php";
                  </script>';
        } else {
            echo "Error al almacenar los datos: " . mysqli_error($conexion);
        }
    
        mysqli_close($conexion);
    }

?>