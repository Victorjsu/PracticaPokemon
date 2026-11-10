<?php
    session_start();
    //Estableciendo la conexión
    include("../includes/conexion.php");
    //recogida de datos
    $id_user = $_SESSION['id'];
    $id=$_POST['id_noticia'];
    $titulo=$_POST['titulo'];
    $texto = $_POST['texto'];
	$tipo=$_POST['tipo'];

    $consulta = "UPDATE noticia SET titulo='$titulo',texto='$texto,'tipo='$tipo' 
    where id_noticia='$id' AND id_user='$id_user'";

    
    //ejecutamos la sentencia SQL
    mysqli_query($conn,$consulta);
    //copiamos la imagen que nos ha llegado a su carpeta.
    echo mysqli_error($conn );

    //redireccionamos a la web listados (este fichero lo debeis de crar vosotros)
    header ("LOCATION:noticiasAdmin.php");
?>