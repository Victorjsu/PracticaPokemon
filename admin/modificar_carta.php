<?php 
    include("../includes/sesionAdmin.php");

    $id=$_GET['id_carta'];
    include("../includes/conexion.php");
    //Lógica del fichero
    $id_user = $_SESSION['id'];
    $consulta="SELECT * FROM carta WHERE id_carta='$id' AND id_user = '$id_user'";

    $result=mysqli_query($conn,$consulta);
    
    // Comprobamos si no hay probleamas con el ide de la carta en la url
    if(mysqli_num_rows($result) > 0){

        $row=mysqli_fetch_array($result);

        $nombre=$row['nombre'];
        $descripcion=$row['descripcion'];
        $tipo=$row['tipo'];
        $generacion=$row['generacion'];
        
    } else {
        echo "<script>
                alert('Lo sentimos, no se ha encontrado la carta.');
                window.location.href = 'gestionar_carta.php';
            </script>";
    }


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar carta | PokéPortal</title>

    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/crear_carta.css">
</head>

<body class="pagina-crear-carta">

    <div class="pagina">

        <header class="cabecera">
            <a href="inicioUser.php" class="logo" aria-label="PokéPortal, inicio">
                <span class="pokeball" aria-hidden="true"></span>
                <span>Poké<span class="logo-rojo">Portal</span></span>
            </a>

            <?php include('menu.php'); ?>
        </header>

        <main class="contenido-cartas">

            <section class="caja-crear-carta">

                <div class="caja-cabecera">
                    <span class="punto"></span>
                    <span>POKÉPORTAL · GESTIÓN DE COLECCIÓN</span>
                </div>

                <div class="formulario-contenido">

                    <div class="titulo-formulario">
                        <p class="etiqueta-crear">✦ MODICAFIÓN DE TU COLECCIÓN</p>
                        <h1>Modifica tu <span>carta</span></h1>
                        <p>Actuliza los datos de tu Pokémon y mantéen al día a tu colección.</p>
                    </div>

                    <form action="update_carta.php" method="POST">

                        <input type="hidden" name="id_carta" value="<?php echo $id; ?>">

                        <div class="campo">
                            <label for="nombre">Nombre de la carta</label>
                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                placeholder="Ej. Pikachu"
                                value="<?php if($_SERVER['REQUEST_METHOD'] === 'GET'){
                                            echo $nombre;
                                        } ?>"
                                required>
                        </div>

                        <div class="fila-campos">

                            
                            <div class="campo">
                                <label for="tipo">Tipo de Pokémon</label>
                                <select id="tipo" name="tipo" required>
                                    <option value="fuego" <?php if($tipo == "fuego"){ echo "selected"; } ?>>Fuego</option>
                                    <option value="tierra" <?php if($tipo == "tierra"){ echo "selected"; } ?>>Tierra</option>
                                    <option value="agua" <?php if($tipo == "agua"){ echo "selected"; } ?>>Agua</option>
                                    <option value="rayo" <?php if($tipo == "rayo"){ echo "selected"; } ?>>Rayo</option>
                                </select>
                            </div>
                            
                            <div class="campo">
                                <label for="generacion">Generación</label>
                                <select id="generacion" name="generacion" required>
                                    <option value="1" <?php if($generacion == "1"){ echo "selected"; } ?>>Generación 1</option>
                                    <option value="2" <?php if($generacion == "2"){ echo "selected"; } ?>>Generación 2</option>
                                    <option value="3" <?php if($generacion == "3"){ echo "selected"; } ?>>Generación 3</option>
                                    <option value="4" <?php if($generacion == "4"){ echo "selected"; } ?>>Generación 4</option>
                                    <option value="5" <?php if($generacion == "5"){ echo "selected"; } ?>>Generación 5</option>
                                    <option value="6" <?php if($generacion == "6"){ echo "selected"; } ?>>Generación 6</option>
                                    <option value="7" <?php if($generacion == "7"){ echo "selected"; } ?>>Generación 7</option>
                                    <option value="8" <?php if($generacion == "8"){ echo "selected"; } ?>>Generación 8</option>
                                    <option value="9" <?php if($generacion == "9"){ echo "selected"; } ?>>Generación 9</option>
                                </select>
                            </div>
                            
                        </div>
                        <div class="campo">
                            <label for="descripcion">Descripción de la carta</label>
                            <textarea
                                id="descripcion"
                                name="descripcion"
                                rows="4"
                                placeholder="Escribe una breve descripción del Pokémon..."
                                required><?php if($_SERVER['REQUEST_METHOD'] === 'GET'){
                                            echo $descripcion;
                                        } ?></textarea>
                            <small>Describe las características o habilidades de este Pokémon.</small>
                        </div>

                        <div class="acciones-formulario">
                            <a href="gestionar_carta.php" class="boton-volver">Cancelar</a>
                            <button type="submit" class="boton-crear">
                                Modificar carta <span>→</span>
                            </button>
                        </div>

                    </form>

                </div>

                <div class="caja-pie">
                    <span><strong>01</strong> · Revisa los datos</span>
                    <span><strong>02</strong> · Actualiza la información</span>
                    <span><strong>03</strong> · Guarda los cambios</span>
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