<?php
    session_start();
    //Estableciendo la conexión
    include("../includes/conexion.php");
    //recogida de datos
    $id_user = $_SESSION['id'];
    $id=$_POST['id_carta'];
    $nombre=$_POST['nombre'];
	$descripcion=$_POST['descripcion'];
	$tipo=$_POST['tipo'];
	$generacion=$_POST['generacion'];


    $consulta = "UPDATE carta SET nombre='$nombre',descripcion='$descripcion',tipo='$tipo',generacion='$generacion' 
    where id_carta='$id' AND id_user='$id_user'";

    
    //ejecutamos la sentencia SQL
    mysqli_query($conn,$consulta);
    //copiamos la imagen que nos ha llegado a su carpeta.
    echo mysqli_error($conn );

    //redireccionamos a la web listados (este fichero lo debeis de crar vosotros)
    header ("LOCATION:gestionar_carta.php");
?>