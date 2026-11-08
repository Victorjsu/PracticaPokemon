<?php
    session_start();

    include("includes/conexion.php");

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        
        $user = $_POST['nombre_usuario'];
        $pass = $_POST['password'];
    
        // guardamos los datos en las varible de sesión
        $_SESSION['nombreUser'] = $user;

        // Hacemos la consulta
        $consulata = "SELECT * FROM usuario WHERE nombre_user = '$user'";
        
        // Enviasmos la consulta a la base de datos
        $resul = mysqli_query($conn, $consulata);
        echo mysqli_error($conn);
    
        // Comprobamos si el usuria esta en la basea de tados
        if(mysqli_num_rows($resul) == 0){
            $_SESSION['errorS'] = "Error, usuario no registrado";
            header("LOCATION:index.php");
        } elseif (mysqli_num_rows($resul) == 1) {
            // Metemos los datos del usurio en un array
            $datosUsuario = mysqli_fetch_assoc($resul);
            $passbbdd = $datosUsuario['password'];

            // Vemos si la contraseña es correcta
            if($passbbdd == $pass) {
                // Si es correcta guardamos los datos que nos interese
                $_SESSION['nombreUser'] = $datosUsuario['nombre_user'];
                $_SESSION['nombre'] = $datosUsuario['nombre'];
                $_SESSION['id'] = $datosUsuario['id_user'];
                $_SESSION['rol'] = $datosUsuario['rol'];
                $bloqueo = $datosUsuario['bloqueado'];
    
                // Comprobamos si el usurio esta bloqueado o no
                if($bloqueo == 0){
                    // Si no esta bloqueado los redirigimos a sus paginas segun el rol
                    if($_SESSION['rol'] == 0){
                        header("LOCATION:user/inicioUser.php");
                    } elseif ($_SESSION['rol'] == 1) {
                        header("LOCATION:admin/inicioAdmin.php");
                    } else {
                        $_SESSION['errorS'] = "Lo sentimos, estas bloqueado temporalmente";
                        header("LOCATION:index.php");
                    }
                } else {
                    $_SESSION['errorS'] = "Lo sentimos, estas bloqueado temporalmente";
                    header("LOCATION:index.php");
                } 
            } else {
                $_SESSION['errorS'] = "La contraseña es incorrecta";
                header("LOCATION:index.php");
            }
        } 
    }
?>