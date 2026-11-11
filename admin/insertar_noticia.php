<?php
    session_start();
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Estableciendo la conexión
        include("../includes/conexion.php");
        //recogida de datos
        $titulo=$_POST['titulo'];
        $tipo=$_POST['tipo'];
        $texto=$_POST['texto'];
        $id=$_SESSION['id'];

        $consulta = "INSERT INTO noticia (titulo,texto,tipo,id_user) 
        VALUES ('$titulo','$texto','$tipo','$id')";
        //ejecutamos la sentencia SQL
        mysqli_query($conn,$consulta);
        //copiamos la imagen que nos ha llegado a su carpeta.
        echo mysqli_error($conn);
        //redireccionamos al listado de las cartas
        header ("LOCATION:noticiasAdmin.php");
        
    }
?>