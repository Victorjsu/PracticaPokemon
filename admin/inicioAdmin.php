<?php include("../includes/sesionAdmin.php") ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio | PokéPortal</title>
    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/usuario.css">
</head>
<body>
    <div class="pagina">
        <header class="cabecera">
            <a href="inicio.php" class="logo" aria-label="PokéPortal, inicio">
                <span class="pokeball" aria-hidden="true"></span>
                <span>Poké<span class="logo-rojo">Portal</span></span>
            </a>

            <!--MENU-->
            <?php include('menu.php'); ?>
    
        </header>

        <main class="contenido">
            <section class="bienvenida" aria-labelledby="titulo-bienvenida">
                <div class="bienvenida-cabecera">
                    <span class="punto"></span>
                    <span>POKÉPORTAL · ÁREA DE ENTRENADOR</span>
                </div>

                <div class="bienvenida-contenido">
                    <div class="texto-bienvenida">
                        <p class="saludo">¡Hola, <span class="nombre-usuario">Entrenador</span>!</p>
                        <h1 id="titulo-bienvenida">Tu aventura<br><span>continúa aquí.</span></h1>
                        <p class="descripcion">Este es tu espacio para descubrir noticias Pokémon y gestionar tu colección de cartas. ¡Haz que tu Pokédex crezca!</p>
                        <button class="boton-principal" href="cartas.php">Ver mi colección <span aria-hidden="true">→</span></button>
                    </div>

                    <div class="ilustracion-pokedex" aria-hidden="true">
                        <div class="pokedex">
                            <div class="pokedex-superior">
                                <span class="luz luz-grande"></span>
                                <span class="luz luz-roja"></span>
                                <span class="luz luz-amarilla"></span>
                                <span class="luz luz-verde"></span>
                            </div>
                            <div class="pantalla">
                                <div class="pantalla-linea"></div>
                                <div class="pantalla-circulo"><span>★</span></div>
                                <div class="pantalla-linea corta"></div>
                            </div>
                            <div class="pokedex-inferior">
                                <span></span><span></span><span></span>
                            </div>
                        </div>
                        <span class="decoracion decoracion-uno">✦</span>
                        <span class="decoracion decoracion-dos">✧</span>
                    </div>
                </div>

                <div class="bienvenida-pie">
                    <span><strong>01</strong> · Explora</span>
                    <span><strong>02</strong> · Colecciona</span>
                    <span><strong>03</strong> · Descubre</span>
                </div>
            </section>
        </main>

        <footer class="pie">
            <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
            <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
        </footer>
    </div>
</body>
</html>
