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

<body class="pagina-coleccion <?php echo isset($_GET['tipo']) ? $_GET['tipo'] : 'todos'; ?>">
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
                <h1>Mi <span>colección</span> Pokémon</h1>
                <p>Descubre y organiza todas las cartas que forman parte de tu colección.</p>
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
            <div class="filtros-tipo">
                <a href="cartas.php" class="filtro-tipo">Todas</a>
                <a href="cartas.php?tipo=tierra" class="filtro-tipo <?php if (isset($_GET['tipo']) && $_GET['tipo'] == 'tierra') {
                                                                        echo 'seleccionado';
                                                                    } ?>">● Tierra</a>
                <a href="cartas.php?tipo=fuego" class="filtro-tipo <?php if (isset($_GET['tipo']) && $_GET['tipo'] == 'fuego') {
                                                                        echo 'seleccionado';
                                                                    } ?>">● Fuego</a>
                <a href="cartas.php?tipo=agua" class="filtro-tipo <?php if (isset($_GET['tipo']) && $_GET['tipo'] == 'agua') {
                                                                        echo 'seleccionado';
                                                                    } ?>">● Agua</a>
                <a href="cartas.php?tipo=rayo" class="filtro-tipo <?php if (isset($_GET['tipo']) && $_GET['tipo'] == 'rayo') {
                                                                        echo 'seleccionado';
                                                                    } ?>">● Rayo</a>
            </div>
        </section>

        <section class="rejilla-cartas" aria-label="Mi colección de cartas">
            <!-- Datos e ilustraciones de ejemplo: después se cargarán desde la base de datos. -->

            <?php
            //Lógica del fichero
            include("../includes/conexion.php");
            $id = $_SESSION['id'];

            // Cogemos por GET el tipo de pokemon si se ha expecificado
            if (isset($_GET['tipo'])) {
                $tipo = $_GET['tipo'];
                $consulta = "SELECT * FROM carta WHERE id_user = '$id' AND tipo = '$tipo'";
            } else {
                $consulta = "SELECT * FROM carta WHERE id_user = '$id'";
            }

            $result = mysqli_query($conn, $consulta);

            if (mysqli_num_rows($result) > 0) {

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
                                    <span>Generación: <?php echo $row['generacion']; ?></span>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php }
            } else {
                ?>
                <div class="sin-cartas">
                    <div class="icono-sin-cartas">★</div>
                    <h2>¡Todavía no hay cartas!</h2>
                    <p>
                        No hemos encontrado cartas en esta categoría.
                        Añade nuevas cartas a tu colección y aparecerán aquí.
                    </p>
                    <a href="crear_carta.php" class="boton-anadir">Añadir una carta</a>
                </div>

            <?php
            }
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