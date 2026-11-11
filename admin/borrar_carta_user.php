<?php
    $id=$_GET['id_carta'];
    include("../includes/conexion.php");

    // Cogemos la ruta de la carta para poder borrarla del servidor locl
    $consulta = "SELECT imagen FROM carta WHERE id_carta='$id'";
    $result = mysqli_query($conn, $consulta);
    $row = mysqli_fetch_array($result);
    $ruta = $row['imagen'];

    // borramos la carta
    $consulta="DELETE FROM carta WHERE id_carta='$id'";
    mysqli_query($conn, $consulta);

    // borramos la foto del servidor local
    unlink($ruta);

    echo mysqli_error($conn);
    mysqli_close($conn);
    header("LOCATION:gestion_cartas_user.php");
?>