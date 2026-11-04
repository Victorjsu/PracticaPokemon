<?php include("../includes/sesionAdmin.php") ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi colección | PokéPortal</title>
<link rel="stylesheet" href="../css/estructura.css">
<link rel="stylesheet" href="../css/index.css">
<link rel="stylesheet" href="../css/cartas.css">
</head>
<body class="pagina-coleccion">
<header class="cabecera">
    <a href="inicio.php" class="logo" aria-label="PokéPortal, inicio">
        <span class="pokeball" aria-hidden="true"></span><span>Poké<span class="logo-rojo">Portal</span></span>
    </a>
    <nav class="navegacion" aria-label="Navegación principal">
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

<main class="pagina-cartas">
    <section class="portada-coleccion">
        <div class="portada-texto">
            <p class="etiqueta-coleccion"><span aria-hidden="true">●</span> MI POKÉDEX PERSONAL</p>
            <h1>Mi <span>colección</span> Pokémon</h1>
            <p>Descubre y organiza todas las cartas que forman parte de tu colección.</p>
        </div>
        <div class="simbolo-coleccion" aria-hidden="true">
            <div class="disco-pokeball"><span></span></div>
            <i class="destello destello-uno">✦</i><i class="destello destello-dos">✧</i>
        </div>
    </section>

    <section class="controles-coleccion" aria-label="Filtros de la colección">
        <div><h2>Mis cartas</h2><p>Selecciona un tipo para explorar tu colección.</p></div>
        <div class="filtros-tipo" role="group" aria-label="Filtrar cartas por tipo">
            <button class="filtro-tipo seleccionado" type="button" data-tipo="todos" aria-pressed="true">Todas</button>
            <button class="filtro-tipo" type="button" data-tipo="tierra" aria-pressed="false"><span>●</span> Tierra</button>
            <button class="filtro-tipo" type="button" data-tipo="fuego" aria-pressed="false"><span>●</span> Fuego</button>
            <button class="filtro-tipo" type="button" data-tipo="agua" aria-pressed="false"><span>●</span> Agua</button>
            <button class="filtro-tipo" type="button" data-tipo="rayo" aria-pressed="false"><span>●</span> Rayo</button>
        </div>
    </section>

    <section class="rejilla-cartas" aria-label="Mi colección de cartas">
        <!-- Datos e ilustraciones de ejemplo: después se cargarán desde la base de datos. -->
        <article class="carta-pokemon" data-tipo="rayo">
            <div class="carta-ilustracion fondo-rayo"><span class="insignia-tipo">RAYO</span><div class="marco-imagen"><span class="pokemon-placeholder">⚡</span></div><span class="numero-carta">N.º 025</span></div>
            <div class="datos-carta"><div class="nombre-y-puntos"><h3>Pikachu</h3><span>60 PS</span></div><p class="descripcion-carta">Pequeño, eléctrico y siempre listo para la aventura.</p><div class="datos-secundarios"><span>Tipo: Rayo</span><span>Cantidad: 1</span></div></div>
        </article>
        <article class="carta-pokemon" data-tipo="fuego">
            <div class="carta-ilustracion fondo-fuego"><span class="insignia-tipo">FUEGO</span><div class="marco-imagen"><span class="pokemon-placeholder">🔥</span></div><span class="numero-carta">N.º 004</span></div>
            <div class="datos-carta"><div class="nombre-y-puntos"><h3>Charmander</h3><span>70 PS</span></div><p class="descripcion-carta">Su cola arde con una llama que refleja su energía.</p><div class="datos-secundarios"><span>Tipo: Fuego</span><span>Cantidad: 1</span></div></div>
        </article>
        <article class="carta-pokemon" data-tipo="agua">
            <div class="carta-ilustracion fondo-agua"><span class="insignia-tipo">AGUA</span><div class="marco-imagen"><span class="pokemon-placeholder">💧</span></div><span class="numero-carta">N.º 007</span></div>
            <div class="datos-carta"><div class="nombre-y-puntos"><h3>Squirtle</h3><span>60 PS</span></div><p class="descripcion-carta">Un Pokémon tranquilo que se protege con su caparazón.</p><div class="datos-secundarios"><span>Tipo: Agua</span><span>Cantidad: 1</span></div></div>
        </article>
        <article class="carta-pokemon" data-tipo="tierra">
            <div class="carta-ilustracion fondo-tierra"><span class="insignia-tipo">TIERRA</span><div class="marco-imagen"><span class="pokemon-placeholder">⛰</span></div><span class="numero-carta">N.º 027</span></div>
            <div class="datos-carta"><div class="nombre-y-puntos"><h3>Sandshrew</h3><span>70 PS</span></div><p class="descripcion-carta">Se mueve con facilidad entre la arena y la tierra.</p><div class="datos-secundarios"><span>Tipo: Tierra</span><span>Cantidad: 1</span></div></div>
        </article>
    </section>
    <p class="aviso-ejemplo">Cartas de ejemplo para la plantilla. En la versión PHP se mostrarán las cartas guardadas por el usuario.</p>
</main>

<footer class="pie">
        <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
        <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
</footer>

</body>
</html>
