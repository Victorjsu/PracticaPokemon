<?php
    $id=$_GET['id_noticia'];
    include("../includes/conexion.php");

    // borramos la carta
    $consulta="DELETE FROM noticia WHERE id_noticia='$id'";
    mysqli_query($conn, $consulta);


    echo mysqli_error($conn);
    mysqli_close($conn);
    header("LOCATION:noticiasAdmin.php");
?>