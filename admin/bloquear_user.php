<?php
    session_start();

    //Estableciendo la conexión
    include("../includes/conexion.php");
    
    $id = $_GET['id_user'];
    $consulta = "SELECT bloqueado FROM usuario WHERE id_user = '$id'";

    $resul = mysqli_query($conn, $consulta);
    $row = mysqli_fetch_array($resul);

    // vemos si esta o no blequeado
    if($row['bloqueado'] == 0){
        // actulizamos su estado si no esta bloqueado
        $consulta = "UPDATE usuario SET bloqueado='1' where id_user='$id'";
    } else {
        // si esta blequeado lo desbloqueamos
        $consulta = "UPDATE usuario SET bloqueado='0' where id_user='$id'";
    }
    mysqli_query($conn, $consulta);

    //Cerramos la conexión
    mysqli_close($conn);

    header("LOCATION:gestionar_user.php");
?>