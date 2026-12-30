<?php 


include 'conexionDB.php';
//valida que existe el name register en el submit del form
if(isset($_POST["register"])){

    //captura cada campo del form
    $nombreParqueo = mysqli_real_escape_string($conexion,$_POST["namePark"]);
    $NumEspaciosRegulares =mysqli_real_escape_string($conexion,$_POST["NumSpaceRegular"] );
    $NumEspaciosMoto =mysqli_real_escape_string($conexion, $_POST["NumSpaceMoto"]) ;
    $NumEspacios7600 =mysqli_real_escape_string($conexion,$_POST["NumSpace7600"] );
    
    $query = "INSERT INTO parqueo ( `NOMBRE_PARQUEO`, `ESPACIO_REGULAR`, `ESPACIO_MOTO`, `ESPACIO_7600`)
     VALUES ('$nombreParqueo','$NumEspaciosRegulares','$NumEspaciosMoto','$NumEspacios7600')";
  

     $ejecutar = mysqli_query($conexion, $query);



     if ($ejecutar) {
        echo '<script>
                alert("parqueo almacenado exitosamente");
                window.location = "OpcionesADMIN.html";
              </script>';
    } else {
        echo "Error al almacenar los datos: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);

    
}




?>