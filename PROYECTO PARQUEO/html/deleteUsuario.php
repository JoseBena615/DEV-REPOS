<?php
    include 'conexionDB.php';

    $id = $_GET['id'];

    $query_delete = "DELETE FROM usuario WHERE id = '$id'";

    $ejecutar = mysqli_query($conexion,$query_delete);

    if ($ejecutar) {
        # code...
        echo '<script>
                alert("Usuario eliminado exitosamente");
                window.location = "tablaUsuarios.php";
              </script>';
       
    }
?>