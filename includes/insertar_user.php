<?php
    include("conexion.php");

    $nombreUser = $_POST["nombre_usuario"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $password = $_POST["password"];
    $confirmar_password = $_POST["confirmar_password"];
    $email = $_POST["emial"];


    if($password === $password){
        $consulta = "INSERT INTO usuario (nombre,apellidos,password,nombre_user,email,rol,bloqueado) 
        VALUES ('$nombre','$apellido','$password','$nombreUser','$email',0,0)";
    } else{
        
    }
?>