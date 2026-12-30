<?php 

include 'conexionDB.php';
//valida que existe el name register en el submit del form
if(isset($_POST["register"])){


    //captura cada campo del form
    $marca = mysqli_real_escape_string($conexion, $_POST["marca"]);
    $color = mysqli_real_escape_string($conexion, $_POST["color"]);
    $placa = mysqli_real_escape_string($conexion, $_POST["placa"] );
    $tipoVehiculo = mysqli_real_escape_string($conexion,$_POST["tipoVehiculo"]);
    $user = mysqli_real_escape_string($conexion,$_POST["user"] );
    $choice = mysqli_escape_string($conexion, $_POST["choice"]);

    
    $query = "INSERT INTO vehiculo ( `MARCA`, `COLOR`, `PLACA`, `TIPO_VEHICULO`, `DUEÑO`, `LEY_7600`) 
    VALUES ('$marca','$color','$placa','$tipoVehiculo','$user','$choice')";

    $ejecutar = mysqli_query($conexion, $query);

    if ($ejecutar) {
        echo '<script>
                alert("Vehiculo almacenado exitosamente");
                window.location = "OpcionesADMIN.html";
              </script>';
    } else {
        echo "Error al almacenar los datos: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);




    
}




?>