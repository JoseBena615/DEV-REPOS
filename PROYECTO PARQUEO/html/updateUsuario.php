<?php
include 'conexionDB.php';

$id = $_GET['id'];

$query_ = "SELECT * FROM usuario WHERE id = '$id'";
$ejecutar = mysqli_query($conexion,$query_);
$row = mysqli_fetch_array($ejecutar);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario</title>
    <link rel="stylesheet" href="../css/index.css"
    
</head>
<body>
<div class="login-container">
        <h2>EDITAR USUARIO</h2>
        <form action="edit_user.php" method="POST">
             
            <input type="hidden" name="id"                                                                                               value="<?= $row['ID'] ?>">
            <input  size="40" type="text"     name="username"         id="username"           placeholder="Nombre"            required   value="<?= $row['NOMBRE'] ?>"   >
            <input  size="40" type="email"    name="email"            id="email"              placeholder="Correo electrónico"required   value="<?= $row['CORREO ELECTRONICO'] ?>">
            <input  size="40" type="text"     name="fechaNacimiento"  id="fechaNacimiento"    placeholder="Fecha nacimiento"  required   value="<?= $row['FECHA NACIMIENTO'] ?>">
            <input  size="40" type="text"     name="identificacion"   id="identificacion"     placeholder="Identificacion"    required   value="<?= $row['IDENTIFICACION'] ?>">
            <input  size="40" type="text"     name="carne"   id="Numero carné"     placeholder="Numero carné"    required    value="<?= $row['CARNÉ'] ?>"                                                     >
            <input type="radio" name="rol" value="Administrador" id="rol">
            <label for="rol">Administrador de sistema</label>
            <br>
            <input type="radio" name="rol" value="oficial de seguridad" id="rol1" required >
            <label for="rol1">Oficial de seguridad</label>
            <br>
            <input type="radio" name="rol" value="personal Administrativo" id="rol2" required>
            <label for="rol2">Personal Administrativo</label>
            <br>

            <input type="radio" name="rol" value="Estudiante" id="rol3" required>
            <label for="rol3">Estudiante</label>


            
            <input type="submit" name="register" value="modificar">
            
        </form>
        
    </div>
    
</body>
</html>