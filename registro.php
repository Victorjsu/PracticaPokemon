<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta | PokéPortal</title>
    <link rel="stylesheet" href="css/estructura.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/registro.css">
</head>
<body class="pagina-registro">
    <header class="cabecera">
        <a href="index.php" class="logo" aria-label="PokéPortal, inicio">
            <span class="pokeball" aria-hidden="true"></span>
            <span>Poké<span class="logo-rojo">Portal</span></span>
        </a>
        <a class="volver-inicio" href="index.php">Volver al inicio</a>
    </header>

    <main class="contenedor-registro">
        <section class="panel-registro">
            <div class="cabecera-registro">
                <span class="etiqueta-registro">ÚNETE A LA AVENTURA</span>
                <h1>Crea tu cuenta</h1>
                <p>Regístrate en PokéPortal y empieza a crear tu colección Pokémon.</p>
            </div>

            <form class="formulario-registro" action="insertar_user.php" method="post">
                <div class="campo-registro">
                    <label for="nombre_usuario">Nombre de usuario</label>
                    <input type="text" id="nombre_usuario" name="nombre_usuario" placeholder="Ej. Entrenador25" minlength="3" maxlength="30" autocomplete="username" required  value="<?php 
                        if(isset($_SESSION['nombreUser'])){
                            echo $_SESSION['nombreUser'];
                        }?>"
                    >
                </div>

                <div class="fila-registro">
                    <div class="campo-registro">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" maxlength="100" autocomplete="given-name" required value="<?php 
                        if(isset($_SESSION['nombre'])){
                            echo $_SESSION['nombre'];
                        }?>" >
                    </div>
                    <div class="campo-registro">
                        <label for="apellido">Apellido</label>
                        <input type="text" id="apellido" name="apellido" placeholder="Tu apellido" maxlength="100" autocomplete="family-name" required value="<?php 
                        if(isset($_SESSION['apellido'])){
                            echo $_SESSION['apellido'];
                        }?>">
                    </div>
                </div>

                <div class="campo-registro">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="nombre@ejemplo.com" maxlength="255" autocomplete="email" required value="<?php 
                        if(isset($_SESSION['email'])){
                            echo $_SESSION['email'];
                        }?>">
                </div>

                <div class="fila-registro">
                    <div class="campo-registro">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password" placeholder="Crea una contraseña" minlength="4" maxlength="255" autocomplete="new-password" required>
                    </div>
                    <div class="campo-registro">
                        <label for="confirmar_password">Repetir contraseña</label>
                        <input type="password" id="confirmar_password" name="confirmar_password" placeholder="Repítela" minlength="4" maxlength="255" autocomplete="new-password" required>
                    </div>
                </div>

                <?php if(isset($_SESSION['error'])){
                        echo" <div id='error'> <p>".$_SESSION['error']."</p></div>";
                        // borramos la variable de sesion
                        unset($_SESSION['error']);}?>
                

                <button class="boton-registro" type="submit">Crear cuenta <span aria-hidden="true">→</span></button>
                <p class="aviso-registro">Al registrarte, tu cuenta se creará con permisos de usuario. El rol de administrador solo podrá asignarlo el equipo del portal.</p>
            </form>

            <p class="enlace-login">¿Ya tienes una cuenta? <a href="index.php">Inicia sesión</a></p>
        </section>

        <aside class="decoracion-registro" aria-label="Bienvenida a PokéPortal">
            <div class="circulo-decorativo circulo-uno"></div>
            <div class="circulo-decorativo circulo-dos"></div>
            <div class="pokeball-grande" aria-hidden="true"><span></span></div>
            <span class="estrella estrella-uno" aria-hidden="true">✦</span>
            <span class="estrella estrella-dos" aria-hidden="true">✧</span>
            <div class="texto-decorativo">
                <p>PREPARA TU POKÉDEX</p>
                <h2>Tu próxima aventura empieza aquí.</h2>
                <span>Guarda tus cartas favoritas y descubre las novedades de la comunidad.</span>
            </div>
        </aside>
    </main>

    <footer class="pie">
        <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
        <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
    </footer>
</body>
</html>
