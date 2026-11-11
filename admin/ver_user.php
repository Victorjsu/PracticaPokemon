
<?php
    include("../includes/sesionAdmin.php");
    include("../includes/conexion.php");

    // Recogemos el ID del usuario
    $id = $_GET['id_user'];

    // Consultamos sus datos
    $consulta = "SELECT * FROM usuario WHERE id_user='$id'";
    $result = mysqli_query($conn, $consulta);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_array($result);

        $nombre = $row['nombre'];
        $apellidos = $row['apellidos'];
        $nombre_user = $row['nombre_user'];
        $email = $row['email'];
        $rol = $row['rol'];
        $bloqueado = $row['bloqueado'];
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del usuario | PokéPortal</title>

    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/ver_user.css">
</head>

<body>

    <div class="pagina">

        <header class="cabecera">
            <a href="inicioAdmin.php" class="logo">
                <span class="pokeball" aria-hidden="true"></span>
                <span>Poké<span class="logo-rojo">Portal</span></span>
            </a>

            <?php include('menu.php'); ?>
        </header>

        <main class="contenido-usuario">

            <?php if(mysqli_num_rows($result) > 0){ ?>

                <section class="caja-usuario">

                    <div class="caja-cabecera">
                        <span class="punto"></span>
                        POKÉPORTAL · INFORMACIÓN DEL USUARIO
                    </div>

                    <div class="datos-contenido">

                        <div class="titulo-datos">
                            <p>✦ PANEL DE ADMINISTRACIÓN</p>
                            <h1>Datos del <span>usuario</span></h1>
                            <span>Información de la cuenta seleccionada.</span>
                        </div>

                        <div class="dato">
                            <label>Nombre y apellidos</label>
                            <p><?php echo $nombre . " " . $apellidos; ?></p>
                        </div>
                        <div class="dato">
                            <label>Nombre de usuario</label>
                            <p><?php echo $nombre_user; ?></p>
                        </div>
                        <div class="dato">
                            <label>Correo electrónico</label>
                            <p><?php echo $email; ?></p>
                        </div>
                        <div class="fila-datos">
                            <div class="dato">
                                <label>Rol</label>
                                <p>
                                    <?php
                                        if($rol == 1){
                                            echo "Administrador";
                                        } else {
                                            echo "Usuario";
                                        }
                                    ?>
                                </p>
                            </div>
                            <div class="dato">
                                <label>Estado de la cuenta</label>
                                <p>
                                    <?php
                                        if($bloqueado == 0){
                                            echo "Activo";
                                        } else {
                                            echo "Bloqueado";
                                        }
                                    ?>
                                </p>
                            </div>
                        </div>
                        <div class="acciones">
                            <a href="gestionar_user.php" class="boton-volver">
                                ← Volver a usuarios
                            </a>
                        </div>
                    </div>
                    <div class="caja-pie">
                        <span><strong>POKÉPORTAL</strong> · Gestión de usuarios</span>
                    </div>

                </section>

            <?php } else { ?>

                <section class="caja-usuario">
                    <div class="datos-contenido">
                        <h1>Usuario no encontrado</h1>
                        <p>No hemos encontrado la cuenta solicitada.</p>
                        <a href="gestionar_user.php" class="boton-volver">Volver</a>
                    </div>
                </section>

            <?php } 
                mysqli_close($conn);
            ?>

        </main>

        <footer class="pie">
            <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
            <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
        </footer>

    </div>

</body>
</html>

