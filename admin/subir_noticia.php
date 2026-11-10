
<?php include("../includes/sesionAdmin.php") ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear noticia | PokéPortal</title>

    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/noticias.css">
    <link rel="stylesheet" href="../css/crear_noticia.css">
</head>

<body>

    <div class="pagina">

        <header class="cabecera">
            <a href="inicioAdmin.php" class="logo" aria-label="PokéPortal, inicio">
                <span class="pokeball" aria-hidden="true"></span>
                <span>Poké<span class="logo-rojo">Portal</span></span>
            </a>

            <?php include('menu.php'); ?>
        </header>

        <main class="contenido-crear-noticia">

            <section class="caja-crear-noticia">

                <div class="caja-cabecera">
                    <span class="punto"></span>
                    <span>POKÉPORTAL · GESTIÓN DE NOTICIAS</span>
                </div>

                <div class="formulario-contenido">

                    <div class="titulo-formulario">
                        <p class="etiqueta-crear">✦ NOVEDADES DE POKÉPORTAL</p>
                        <h1>Publicar nueva <span>noticia</span></h1>
                        <p>Comparte las últimas novedades, eventos y noticias con la comunidad Pokémon.</p>
                    </div>

                    <form action="insertar_noticia.php" method="POST">

                        <div class="campo">
                            <label for="titulo">Título de la noticia</label>
                            <input
                                type="text"
                                id="titulo"
                                name="titulo"
                                placeholder="Ej. ¡Nuevo evento Pokémon!"
                                required>
                        </div>

                        <div class="campo">
                            <label for="tipo">Categoría de la noticia</label>
                            <select id="tipo" name="tipo" required>
                                <option value="">Selecciona una categoría</option>
                                <option value="evento">Evento</option>
                                <option value="cartas">Cartas</option>
                                <option value="comunidad">Comunidad</option>
                            </select>
                        </div>

                        <div class="campo">
                            <label for="texto">Contenido de la noticia</label>
                            <textarea
                                id="texto"
                                name="texto"
                                rows="7"
                                placeholder="Escribe aquí el contenido de la noticia..."
                                required></textarea>
                            <small>Redacta la información que quieres compartir con los usuarios.</small>
                        </div>

                        <div class="acciones-formulario">
                            <a href="noticiasAdmin.php" class="boton-volver">Cancelar</a>
                            <button type="submit" class="boton-crear">
                                Publicar noticia <span>→</span>
                            </button>
                        </div>

                    </form>

                </div>

                <div class="caja-pie">
                    <span><strong>01</strong> · Escribe el título</span>
                    <span><strong>02</strong> · Elige la categoría</span>
                    <span><strong>03</strong> · Publica la noticia</span>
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
