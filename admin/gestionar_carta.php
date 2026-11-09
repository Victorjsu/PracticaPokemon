<?php
include("../includes/sesionAdmin.php")
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de colección | PokéPortal</title>
    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/cartas.css">
</head>

<body class="pagina-coleccion">
    <header class="cabecera">
        <a href="inicioUser.php" class="logo" aria-label="PokéPortal, inicio">
            <span class="pokeball" aria-hidden="true"></span><span>Poké<span class="logo-rojo">Portal</span></span>
        </a>
        <!--MENU-->
        <?php include('menu.php'); ?>

    </header>

    <main class="pagina-cartas">
        <section class="portada-coleccion">
            <div class="portada-texto">
                <p class="etiqueta-coleccion"><span aria-hidden="true">●</span> MI POKÉDEX PERSONAL</p>
                <h1>Gestionar mi <span>colección</span> Pokémon</h1>
                <p>Elimina o modifica las cartas que forman parte de tu colección.</p>
            </div>
            <div class="simbolo-coleccion" aria-hidden="true">
                <div class="disco-pokeball"><span></span></div>
                <i class="destello destello-uno">✦</i><i class="destello destello-dos">✧</i>
            </div>
        </section>

        <section class="controles-coleccion" aria-label="Filtros de la colección">
            <div>
                <h2>Mis cartas</h2>
                <p>Selecciona un tipo para explorar tu colección.</p>
            </div>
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

            <?php
            //Lógica del fichero
            include("../includes/conexion.php");
            $id = $_SESSION['id'];
            $consulta = "SELECT * FROM carta WHERE id_user = '$id'";
            $result = mysqli_query($conn, $consulta);

            while ($row = mysqli_fetch_array($result)) {
                $ruta = $row['imagen'];
            ?>
                <article class="carta-pokemon" data-tipo="<?php echo $row['tipo']; ?>">
                    <div class="fondo-<?php echo strtolower($row['tipo']); ?>">

                        <div class="carta-ilustracion">
                            <span class="insignia-tipo"><?php echo strtoupper($row['tipo']); ?></span>
                            <div class="marco-imagen">
                                <span class="pokemon-placeholder"><img src="<?php echo $ruta; ?>" alt="<?php echo $row['nombre']; ?>"></span>
                            </div>
                            <span class="numero-carta"><?php echo $row['id_carta']; ?></span>
                        </div>
                        <div class="datos-carta">
                            <div class="nombre-y-puntos">
                                <h3><?php echo $row['nombre']; ?></h3>
                            </div>
                            <p class="descripcion-carta"><?php echo $row['descripcion']; ?></p>
                            <div class="datos-secundarios">
                                <span>Tipo: <?php echo $row['tipo']; ?></span>
                            </div>
                        </div>

                        <div class="acciones-carta">
                            <a href="modificar_carta.php?id_carta=<?php echo $row['id_carta']; ?>" class="boton-modificar">Modificar</a>
                            <a href="borrar_carta.php?id_carta=<?php echo $row['id_carta']; ?>" class="boton-eliminar" onclick="return confirm('¿Estás seguro de que quieres eliminar esta carta?');">Eliminar</a>
                        </div>
                    </div>
                </article>
            <?php }
            //Cerramos la conexión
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