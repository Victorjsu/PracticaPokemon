<?php include("../includes/sesionAdmin.php") ?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokéPortal | Gestionar usuarios</title>
    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/gestionar_user.css">
</head>

<body>

    <div class="admin-bar">
        <span class="admin-dot"></span>
        <span>POKÉPORTAL · ÁREA DE ADMINISTRACIÓN</span>
    </div>
    <header class="cabecera">
        <a href="inicio.php" class="logo" aria-label="PokéPortal, inicio">
            <span class="pokeball" aria-hidden="true"></span>
            <span>Poké<span class="logo-rojo">Portal</span></span>
        </a>
        <!--MENU-->
        <?php include('menu.php'); ?>

    </header>

    <main class="container">
        <section class="intro">
            <div class="intro-text">
                <p class="eyebrow">PANEL DE CONTROL</p>
                <h1>Gestionar <span>usuarios</span></h1>
                <p class="description">
                    Consulta los datos de las cuentas, gestiona sus cartas y controla
                    el acceso a PokéPortal.
                </p>
            </div>
            <div class="intro-mark" aria-hidden="true">
                <span></span>
            </div>
        </section>

        <!-- Usuarios ficticios para mostrar la maqueta -->

        <?php
        include("../includes/conexion.php");

        // Obtenemos el ID del administrador conectado
        $id = $_SESSION['id'];

        // Consultamos todos los usuarios excepto el administrador actual
        $consulta = "SELECT * FROM usuario WHERE id_user != '$id'";
        $result = mysqli_query($conn, $consulta);
        ?>

        <section class="user-grid" aria-label="Usuarios registrados">

            <?php
            if (mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_array($result)) {

                    $nombre = $row['nombre_user'];
                    $bloqueado = $row['bloqueado'];
                    $id_user = $row['id_user'];
            ?>

                    <article class="user-card">
                        <div class="user-info">
                            <div class="user-heading">
                                <h2><?php echo $nombre; ?></h2>
                                <?php
                                if ($bloqueado == 0) {
                                ?>
                                    <span class="status active-status">
                                        <span class="status-dot"></span>
                                        Activo
                                    </span>
                                <?php
                                } else {
                                ?>
                                    <span class="status blocked-status">
                                        <span class="status-dot"></span>
                                        Bloqueado
                                    </span>
                                <?php
                                }
                                ?>
                            </div>
                            <p>Cuenta de usuario</p>
                        </div>

                        <div class="actions">
                            <a href="ver_user.php?id_user=<?php echo $id_user; ?>" class="btn btn-neutral"> Ver datos</a>
                            <a href="gestion_cartas_user.php?id_user=<?php echo $id_user; ?>" class="btn btn-neutral"> Gestionar cartas</a>
                            <?php
                            if ($bloqueado == 0) {
                            ?>
                                <a href="bloquear_user.php?id_user=<?php echo $id_user; ?>" class="btn btn-block">Bloquear</a>
                            <?php
                            } else {
                            ?>
                                <a href="bloquear_user.php?id_user=<?php echo $id_user; ?>" class="btn btn-unblock">Desbloquear</a>
                            <?php
                            }
                            ?>
                        </div>
                    </article>

                <?php
                }}
                mysqli_close($conn);
            ?>
        </section>
    </main>

    <footer class="pie">
        <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
        <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
    </footer>
</body>

</html>