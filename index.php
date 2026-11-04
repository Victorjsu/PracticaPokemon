<?php 
    session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | PokéPortal</title>
    <link rel="stylesheet" href="css/estructura.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/login.css">
</head>

<body class="pagina-login">
    <header class="cabecera-index">
        <a href="index.php" class="logo" aria-label="PokéPortal, inicio">
            <span class="pokeball" aria-hidden="true"></span>
            <span>Poké<span class="logo-rojo">Portal</span></span>
        </a>
    </header>
    <main class="contenedor-login">
        <section class="panel-login">
            <div class="cabecera-login">
                <span class="etiqueta-login">QUÉ BUENO TENERTE DE VUELTA</span>
                <h1>Inicia sesión</h1>
                <p>Accede a tu cuenta y continúa disfrutando de tu colección Pokémon.</p>
            </div>
            <form class="formulario-login" action="acceso.php" method="post">
                <div class="campo-login">
                    <label for="nombre_usuario">Nombre de usuario</label>
                    <input type="text" id="nombre_usuario" name="nombre_usuario"
                        placeholder="Ej. Entrenador25" autocomplete="username" required value="<?php 
                        if(isset($_SESSION['nombreUser'])){
                            echo $_SESSION['nombreUser'];
                        }?>"
                        >
                </div>
                <div class="campo-login">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="Introduce tu contraseña"
                        autocomplete="current-password" required>
                </div>

                <?php if(isset($_SESSION['errorS'])){
                    echo" <div id='error'> <p>".$_SESSION['errorS']."</p></div>";
                    // borramos la variable de sesion
                    unset($_SESSION['errorS']); }
                ?>

                <button class="boton-login" type="submit">Iniciar sesión <span aria-hidden="true">→</span></button>
            </form>
            <p class="enlace-registro">¿Todavía no tienes una cuenta? <a href="registro.php">Crea una cuenta</a></p>
        </section>
        <aside class="decoracion-login" aria-label="Bienvenida de nuevo a PokéPortal">
            <div class="circulo-decorativo circulo-uno"></div>
            <div class="circulo-decorativo circulo-dos"></div>
            <div class="pokeball-grande" aria-hidden="true"><span></span></div>
            <span class="estrella estrella-uno" aria-hidden="true">✦</span>
            <span class="estrella estrella-dos" aria-hidden="true">✧</span>
            <div class="texto-decorativo">
                <p>TU AVENTURA TE ESPERA</p>
                <h2>Vuelve a tu mundo Pokémon.</h2>
                <span>Consulta tu colección, descubre noticias y sigue completando tu Pokédex.</span>
            </div>
        </aside>
    </main>
<!--Mensaje para comprobar si el usurio esta guarado-->
    <script>
        <?php
            if(isset($_SESSION['mensaje'])){
                echo $_SESSION['mensaje'];
                // borramos la variable de sesion
                unset($_SESSION['mensaje']);
            }
            
        ?>
    </script>
    <footer class="pie">
        <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
        <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
    </footer>
</body>

</html>