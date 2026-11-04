<?php
    session_start();

    include("conexion.php");
    // Le indicamos al programa que se siga ejecutando aun que haya en error con la bbdd
    mysqli_report(MYSQLI_REPORT_OFF);

    $nombreUser = $_POST["nombre_usuario"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $password = $_POST["password"];
    $confirmar_password = $_POST["confirmar_password"];
    $email = $_POST["emial"];

    if($password === $confirmar_password){
        // Hacemos la consulta
        $consulta_insertar = "INSERT INTO usuario (nombre,apellidos,password,nombre_user,email,rol,bloqueado) 
        VALUES ('$nombre','$apellido','$password','$nombreUser','$email','0','0')";

        // Enviasmos la consulta a la base de datos
        $resul = mysqli_query($conn, $consulta_insertar);
        

        if($resul) {
            //echo "<script>alert('Usuario resgitrado correctamente');</script>";
            header("LOCATION:index.php");
        } else {
            header("LOCATION:registro.php");
        }

    } else{
        
    }
?>
