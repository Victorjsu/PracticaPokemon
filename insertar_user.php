<?php
    session_start();

    include("includes/conexion.php");
    // Le indicamos al programa que se siga ejecutando aun que haya en error con la bbdd
    mysqli_report(MYSQLI_REPORT_OFF);


    if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
        $nombreUser = $_POST["nombre_usuario"];
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $password = $_POST["password"];
        $confirmar_password = $_POST["confirmar_password"];
        $email = $_POST["email"];
    
        // guardamos los datos en las varible de sesión
        $_SESSION['nombreUser'] = $nombreUser;
        $_SESSION['nombre'] = $nombre;
        $_SESSION['apellido'] = $apellido;
        $_SESSION['email'] = $email;
    
        if($password === $confirmar_password){
            // Hacemos la consulta
            $consulta_insertar = "INSERT INTO usuario (nombre,apellidos,password,nombre_user,email,rol,bloqueado) 
            VALUES ('$nombre','$apellido','$password','$nombreUser','$email','0','0')";
    
            // Enviasmos la consulta a la base de datos
            $resul = mysqli_query($conn, $consulta_insertar);
            echo mysqli_error($conn); 
    
            if($resul) {
                $_SESSION['mensaje']="alert('Usuario resgitrado correctamente');";
                header("LOCATION:index.php");
            } else {
                $_SESSION['error']="El nombre de usuario no esta disponible o el e-mail ya esta registrado";
                header("LOCATION:registro.php");
            }
    
        } else{
            $_SESSION['error']="La contraseña no coincide vuelve a introducirlo";
            header("LOCATION:registro.php");
        }
    }
?>
