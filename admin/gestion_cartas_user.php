
<?php
include("../includes/sesionAdmin.php");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de cartas de usuarios | PokéPortal</title>

    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/cartas.css">
</head>

<body class="pagina-coleccion">

    <header class="cabecera">
        <a href="inicioAdmin.php" class="logo" aria-label="PokéPortal, inicio">
            <span class="pokeball" aria-hidden="true"></span>
            <span>Poké<span class="logo-rojo">Portal</span></span>
        </a>

        <?php include("menu.php"); ?>
    </header>

    <main class="pagina-cartas">

        <!-- Presentación del panel -->
        <section class="portada-coleccion portada-admin">
            <div class="portada-texto">
                <p class="etiqueta-coleccion">
                    <span aria-hidden="true">●</span>
                    ÁREA DE ADMINISTRACIÓN
                </p>
                <?php
                    include("../includes/conexion.php");

                    // recogemso el id
                    $id = $_GET['id_user'];

                    // Consultamos todos los usuarios excepto el administrador actual
                    $consulta = "SELECT nombre_user FROM usuario WHERE id_user = '$id'";
                    $result = mysqli_query($conn, $consulta);
                    $row = mysqli_fetch_array($result);
                ?>
                <h1>Gestión de cartas de <span><?php echo $row['nombre_user']; ?></span></h1>
                <p>
                    Consulta las cartas añadidas por los usuarios de PokéPortal
                    y elimina aquellas que no cumplan las normas.
                </p>
            </div>            
            <div class="simbolo-coleccion" aria-hidden="true">
                <div class="disco-pokeball"><span></span></div>
                <i class="destello destello-uno">✦</i><i class="destello destello-dos">✧</i>
            </div>
        </section>

        <!-- Cartas de todos los usuarios -->
        <section class="rejilla-cartas" aria-label="Cartas de todos los usuarios">

            <?php
                // Consultamos todas las cartas
                $consulta = "SELECT * FROM carta WHERE id_user = '$id'";
                $result = mysqli_query($conn, $consulta);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        $ruta = $row['imagen'];
            ?>
                    <article class="carta-pokemon" data-tipo="<?php echo $row['tipo']; ?>">

                        <div class="fondo-<?php echo strtolower($row['tipo']); ?>">

                            <div class="carta-ilustracion">

                                <span class="insignia-tipo">
                                    <?php echo strtoupper($row['tipo']); ?>
                                </span>

                                <div class="marco-imagen">
                                    <img src="<?php echo $ruta; ?>"
                                        alt="<?php echo $row['nombre']; ?>">
                                </div>

                                <span class="numero-carta">
                                    #<?php echo $row['id_carta']; ?>
                                </span>

                            </div>

                            <div class="datos-carta">

                                <div class="nombre-y-puntos">
                                    <h3><?php echo $row['nombre']; ?></h3>
                                </div>

                                <p class="descripcion-carta">
                                    <?php echo $row['descripcion']; ?>
                                </p>

                                <div class="datos-secundarios">
                                    <span>Tipo: <?php echo $row['tipo']; ?></span>
                                    <span>Generación: <?php echo $row['generacion']; ?></span>
                                </div>

                            </div>

                            <div class="acciones-carta">

                                <a href="borrar_carta_user.php?id_carta=<?php echo $row['id_carta']; ?>"
                                class="boton-eliminar"
                                onclick="return confirm('¿Seguro que quieres eliminar esta carta?');">
                                    Eliminar carta
                                </a>

                            </div>

                        </div>

                    </article>

                <?php

                }

            } else {
                ?>
                <div class="sin-cartas">
                    <div class="icono-sin-cartas">📂</div>
                    <h3>No hay cartas registradas</h3>
                    <p>Cuando los usuarios añadan cartas, aparecerán aquí.</p>
                </div>
            <?php
            }
            mysqli_close($conn);
            ?>

        </section>
    </main>

</body>
</html>
