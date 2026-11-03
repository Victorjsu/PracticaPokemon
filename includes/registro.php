<?php
    include("conexion.php");

    $nombreUser = $_POST["nombre_usuario"];
    $email = $_POST["emial"];

    $consulta = "SELECT * FROM usuario WHERE 'email' = $email OR 'nombre_user' = $nombreUser";
?>