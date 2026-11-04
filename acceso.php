<?php
    session_start();

    include("includes/conexion.php");

    $user = $_POST['nombre_usuario'];
    $pass = $_POST['password'];

    $consulata = "SELECT * FROM usuarios WHERE dni = '$user' AND password = '$pass'";
    // echo $consulata

    $resul = mysqli_query($conn, $consulata);

    echo mysqli_error($conn);

    if(mysqli_num_rows($resul) == 0){
        echo "Error, usuario no registrado";
    } elseif (mysqli_num_rows($resul) == 1) {
        echo "Usuario registrado";
        $datosUsuario = mysqli_fetch_assoc($resul);
        $_SESSION['dniU'] = $datosUsuario['dni'];
        $_SESSION['nombreU'] = $datosUsuario['nombre'];
        $_SESSION['rolU'] = $datosUsuario['rol'];
        $rolU = $datosUsuario['rol'];

        if($rolU == 0){
            header("LOCATION:user/inicioUser.html");
        } elseif ($rolU == 1) {
            header("LOCATION:admin/inicioAmind.html");
        } else {
            header("LOCATION:construccion.php");
        }
    } else {
        echo "Erro en la bbdd";
    }
?>