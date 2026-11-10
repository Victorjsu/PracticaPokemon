<?php 
    include("../includes/sesionAdmin.php");

    $id=$_GET['id_noticia'];
    include("../includes/conexion.php");

    $consulta="SELECT * FROM noticia WHERE id_noticia='$id'";

    $result=mysqli_query($conn,$consulta);
    
    // Comprobamos si no hay probleamas con el ide de la carta en la url
    if(mysqli_num_rows($result) > 0){

        $row=mysqli_fetch_array($result);

        $titulo=$row['titulo'];
        $texto=$row['texto'];
        $tipo=$row['tipo'];        
    } else {
        echo "<script>
                alert('Lo sentimos, no se ha encontrado la noticia.');
                window.location.href = 'noticiasAdmin.php';
            </script>";
    }

?>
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

                    <form action="update_noticia.php" method="POST">

                        <div class="campo">
                            <label for="titulo">Título de la noticia</label>
                            <input
                                type="text"
                                id="titulo"
                                name="titulo"
                                placeholder="Ej. ¡Nuevo evento Pokémon!"
                                required
                                value="<?php if($_SERVER['REQUEST_METHOD'] === 'GET'){
                                            echo $titulo;
                                        } ?>"
                                >
                        </div>

                        <div class="campo">
                            <label for="tipo">Categoría de la noticia</label>
                            <select id="tipo" name="tipo" required>
                                <option value="evento" <?php if($tipo == "evento"){ echo "selected"; } ?>>Evento</option>
                                <option value="cartas" <?php if($tipo == "cartas"){ echo "selected"; } ?>>Cartas</option>
                                <option value="comunidad" <?php if($tipo == "comunidad"){ echo "selected"; } ?>>Comunidad</option>
                            </select>
                        </div>

                        <div class="campo">
                            <label for="texto">Contenido de la noticia</label>
                            <textarea
                                id="texto"
                                name="texto"
                                rows="7"
                                placeholder="Escribe aquí el contenido de la noticia..."
                                required><?php if($_SERVER['REQUEST_METHOD'] === 'GET'){
                                            echo $texto;
                                        } ?></textarea>
                            <small>Redacta la información que quieres compartir con los usuarios.</small>
                        </div>

                        <div class="acciones-formulario">
                            <a href="noticiasAdmin.php" class="boton-volver">Cancelar</a>
                            <button type="submit" class="boton-crear">
                                Modificar noticia <span>→</span>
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
