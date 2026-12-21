<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
    
</head>
<body>
    <div class="table-container">
        <h2>Lista de Usuarios</h2>

        <a href="OpcionesADMIN.html">volver</a>
        <form action="ModificarUsuario.php" method="POST">
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo Electrónico</th>
                        <th>Fecha de Nacimiento</th>
                        <th>Identificación</th>
                        <th>Carné</th>
                        <th>Rol</th>
                        <th>contraseña</th>
                    </tr>
                    <?php
                    include 'conexionDB.php';
                      $query_select = "SELECT * FROM usuario "; 
                      $resultado =   mysqli_query($conexion, $query_select);
                      while($mostrar = mysqli_fetch_array($resultado)){
                    ?>
                    <tr>
                        <td><?php echo  $mostrar['ID']  ?> </td>
                        <td><?php echo  $mostrar['NOMBRE']  ?> </td>
                        <td><?php echo  $mostrar['CORREO ELECTRONICO']  ?> </td>
                        <td><?php echo  $mostrar['FECHA NACIMIENTO']  ?> </td>
                        <td><?php echo  $mostrar['IDENTIFICACION']  ?> </td>
                        <td><?php echo  $mostrar['CARNÉ']  ?> </td>
                        <td><?php echo  $mostrar['ROL']  ?> </td>
                        <td><?php echo  $mostrar['PASSWORD']  ?> </td>
                        <td> <a href="updateUsuario.php?id=<?php echo  $mostrar['ID']  ?>">modificar</a></td>
                        <td> <a href="deleteUsuario.php?id= <?php echo  $mostrar['ID']  ?>">eliminar</a></td>
                    </tr>

                    <?php
                      }
                    ?>
                </thead>
            
            </table>
        </form>
    </div>
</body>
</html>