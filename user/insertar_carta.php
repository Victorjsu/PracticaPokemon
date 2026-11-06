<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        //Estableciendo la conexión
        include("../includes/conexio.php");
        //recogida de datos
        $nombre=$_POST['nombre'];
        $tipo=$_POST['tipo'];
        $generacion=$_POST['generacion'];
        // Usamos el uniqid para que le un id unico a la foto de manera aleatoria
        $img="../img/".uniqid().".jpg";
        $consulta = "INSERT INTO productos (nombre,tipo,generacion,imagen) 
        VALUES ('$nombre','$tipo','$generacion','$img')";
        //ejecutamos la sentencia SQL
        mysqli_query($conn,$consulta);
        //copiamos la imagen que nos ha llegado a su carpeta.
        echo mysqli_error($conn );
        $ruta=$img;
        COPY($_FILES["imagen"]["tmp_name"],$ruta);
        //redireccionamos a la web listados (este fichero lo debeis de crar vosotros)
        header ("LOCATION:cartas.php");
        
    }
?>
