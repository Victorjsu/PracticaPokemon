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
            <?php
                //Lógica del fichero
                include("../includes/conexion.php");
                $consulta="SELECT * FROM noticia ORDER BY fecha DESC";
                $result=mysqli_query($conn,$consulta);

                while ($row=mysqli_fetch_array($result)){ 
            ?>
            <article class="tarjeta-noticia">
                <div class="imagen-noticia imagen-<?php echo strtolower($row['tipo']); ?>" aria-hidden="true">
                    <span class="pokeball-noticia"></span><span class="etiqueta-imagen"><?php echo strtoupper($row['tipo']); ?></span>
                </div>
                <div class="contenido-noticia">
                    <p class="meta-noticia"><span><?php echo strtoupper($row['tipo']);?></span> · <?php echo date("d M Y", strtotime($row['fecha'])); ?></p>
                    <h2><?php echo $row['titulo']; ?></h2>
                    <p><?php echo $row['texto']; ?></p>
                    <div class="acciones-noticia">
                            <a href="modificar_noticia.php?id_noticica=<?php echo $row['id_noticia']; ?>" class="boton-modificar">Modificar</a>
                            <a href="borrar_noticia.php?id_noticia=<?php echo $row['id_noticia']; ?>" class="boton-eliminar" onclick="return confirm('¿Estás seguro de que quieres eliminar esta noticia?');">Eliminar</a>
                    </div>
                </div>
            </article>
            <?php } ?>
        </section>
    </main>

    <footer class="pie">
        <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
        <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
    </footer>
</body>
</html>
