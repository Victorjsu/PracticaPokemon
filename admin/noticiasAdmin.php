<?php include("../includes/sesionAdmin.php") ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noticias | PokéPortal</title>
    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/noticias.css">
</head>
<body>
    <header class="cabecera">
            <a href="inicio.php" class="logo" aria-label="PokéPortal, inicio">
                <span class="pokeball" aria-hidden="true"></span>
                <span>Poké<span class="logo-rojo">Portal</span></span>
            </a>

            <!--MENU-->
            <?php include('menu.php'); ?>
    
        </header>

    <main class="pagina-noticias">
        <section class="encabezado-noticias">
            <p class="etiqueta-noticias"><span aria-hidden="true">●</span> CENTRO DE NOTICIAS</p>
            <h1>Las últimas novedades<br><span>del mundo Pokémon.</span></h1>
            <p class="intro-noticias">Descubre novedades, eventos y noticias para mantenerte al día en tu aventura Pokémon.</p>
        </section>

        <section class="listado-noticias" aria-label="Noticias publicadas">
            <article class="tarjeta-noticia">
                <div class="imagen-noticia imagen-evento" aria-hidden="true">
                    <span class="pokeball-noticia"></span><span class="etiqueta-imagen">EVENTOS</span>
                </div>
                <div class="contenido-noticia">
                    <p class="meta-noticia"><span>EVENTOS</span> · 02 NOV 2026</p>
                    <h2>¡Nuevos eventos llegan al mundo Pokémon!</h2>
                    <p>Descubre los próximos eventos y prepárate para disfrutar de nuevas aventuras junto a tus Pokémon favoritos.</p>
                    <button type="submit" class="eliminar_noticia">Eliminar</button>
                    <button type="submit" class="modificar_noticia">Modificar</button>
                </div>
            </article>
            <article class="tarjeta-noticia">
                <div class="imagen-noticia imagen-cartas" aria-hidden="true">
                    <span class="estrella-noticia">★</span><span class="etiqueta-imagen">COLECCIÓN</span>
                </div>
                <div class="contenido-noticia">
                    <p class="meta-noticia"><span>COLECCIÓN</span> · 28 OCT 2026</p>
                    <h2>Consejos para organizar tu colección de cartas</h2>
                    <p>Ordena tus cartas, descubre cuáles tienes y mantén tu colección organizada desde PokéPortal.</p>
                    <button type="submit" class="eliminar_noticia">Eliminar</button>
                    <button type="submit" class="modificar_noticia">Modificar</button>
                </div>
            </article>
            <article class="tarjeta-noticia">
                <div class="imagen-noticia imagen-comunidad" aria-hidden="true">
                    <span class="comunidad-icono">✦</span><span class="etiqueta-imagen">COMUNIDAD</span>
                </div>
                <div class="contenido-noticia">
                    <p class="meta-noticia"><span>COMUNIDAD</span> · 24 OCT 2026</p>
                    <h2>Comparte tu pasión por Pokémon</h2>
                    <p>La comunidad crece cuando compartimos nuestras colecciones y disfrutamos juntos de esta afición.</p>
                    <button type="submit" class="eliminar_noticia">Eliminar</button>
                    <button type="submit" class="modificar_noticia">Modificar</button>
            </article>
        </section>
    </main>

    <footer class="pie">
        <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
        <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
    </footer>
</body>
</html>
