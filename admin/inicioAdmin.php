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

            <nav class="navegacion" aria-label="Navegación principal">
                <a class="enlace-nav activo" href="inicio.php">Inicio</a>

                <div class="desplegable">
                    <button class="boton-desplegable" type="button" aria-haspopup="true">
                        Cartas Pokémon <span class="flecha" aria-hidden="true">▾</span>
                    </button>
                    <div class="submenu">
                        <a href="cartas.php">Consultar colección</a>
                        <a href="subir_carta.php">Subir carta</a>
                        <a href="modificar_carta.php">Modificar carta</a>
                        <a href="eliminar_carta.php">Eliminar carta</a>
                    </div>
                </div>

                <div class="desplegable">
                    <button class="boton-desplegable" type="button" aria-haspopup="true">
                        Noticias <span class="flecha" aria-hidden="true">▾</span>
                    </button>
                    <div class="submenu">
                        <a href="noticias.php">Ver noticias</a>
                        <a href="subir_noticia.php">Subir noticias</a>
                    </div>
                </div>
                
                <a class="enlace-nav" href="gestionar_user.php">Gestionar usuario</a>

                <a class="enlace-cerrar" href="cerrar_sesion.php">Cerrar sesión <span aria-hidden="true">↗</span></a>
            </nav>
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
                        <a class="boton-principal" href="cartas.php">Ver mi colección <span aria-hidden="true">→</span></a>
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
