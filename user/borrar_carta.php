<?php
    $id=$_GET['id_carta'];
    include("../includes/conexion.php");
    $consulta="DELETE FROM carta WHERE id_carta='$id'";
    mysqli_query($conn, $consulta);
    echo mysqli_error($conn);
    mysqli_close($conn);
    header("LOCATION:gestionar_carta.php");
?>