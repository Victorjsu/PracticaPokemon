<?php
    session_start();
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Estableciendo la conexión
        include("../includes/conexion.php");
        //recogida de datos
        $nombre=$_POST['nombre'];
        $tipo=$_POST['tipo'];
        $generacion=$_POST['generacion'];
        $descripcion=$_POST['descripcion'];
        $id=$_SESSION['id'];
        // Usamos el uniqid para que le un id unico a la foto de manera aleatoria
        $img="../img/".uniqid().".jpg";
        $consulta = "INSERT INTO carta (nombre,descripcion,tipo,generacion,id_user,imagen) 
        VALUES ('$nombre','$descripcion','$tipo','$generacion','$id','$img')";
        //ejecutamos la sentencia SQL
        mysqli_query($conn,$consulta);
        //copiamos la imagen que nos ha llegado a su carpeta.
        echo mysqli_error($conn );
        $ruta=$img;
        COPY($_FILES["imagen"]["tmp_name"],$ruta);
        //redireccionamos al listado de las cartas
        header ("LOCATION:cartas.php");
        
    }
?>
