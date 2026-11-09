<?php include("../includes/sesionAdmin.php") ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear carta | PokéPortal</title>

    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/crear_carta.css">
</head>

<body class="pagina-crear-carta">

    <div class="pagina">

        <header class="cabecera">
            <a href="inicioAdmin.php" class="logo" aria-label="PokéPortal, inicio">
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
                        <p class="etiqueta-crear">✦ AMPLÍA TU COLECCIÓN</p>
                        <h1>Crear nueva <span>carta</span></h1>
                        <p>Añade un nuevo Pokémon a tu colección y sigue completando tu aventura.</p>
                    </div>

                    <form action="insertar_carta.php" method="POST" enctype="multipart/form-data">

                        <div class="campo">
                            <label for="nombre">Nombre de la carta</label>
                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                placeholder="Ej. Pikachu"
                                required>
                        </div>

                        <div class="fila-campos">

                            
                            <div class="campo">
                                <label for="tipo">Tipo de Pokémon</label>
                                <select id="tipo" name="tipo" required>
                                    <option value="">Selecciona un tipo</option>
                                    <option value="fuego">Fuego</option>
                                    <option value="tierra">Tierra</option>
                                    <option value="agua">Agua</option>
                                    <option value="rayo">Rayo</option>
                                </select>
                            </div>
                            
                            <div class="campo">
                                <label for="generacion">Generación</label>
                                <select id="generacion" name="generacion" required>
                                    <option value="">Selecciona una generación</option>
                                    <option value="1">Generación 1</option>
                                    <option value="2">Generación 2</option>
                                    <option value="3">Generación 3</option>
                                    <option value="4">Generación 4</option>
                                    <option value="5">Generación 5</option>
                                    <option value="6">Generación 6</option>
                                    <option value="7">Generación 7</option>
                                    <option value="8">Generación 8</option>
                                    <option value="9">Generación 9</option>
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
                                required></textarea>
                            <small>Describe las características o habilidades de este Pokémon.</small>
                        </div>
                        
                        <div class="campo">
                            <label for="imagen">Imagen de la carta</label>
                            <input
                                type="file"
                                id="imagen"
                                name="imagen"
                                accept="image/*"
                                required>
                            <small>Selecciona una imagen de tu dispositivo.</small>
                        </div>

                        <div class="acciones-formulario">
                            <a href="cartas.php" class="boton-volver">Cancelar</a>
                            <button type="submit" class="boton-crear">
                                Crear carta <span>→</span>
                            </button>
                        </div>

                    </form>

                </div>

                <div class="caja-pie">
                    <span><strong>01</strong> · Completa los datos</span>
                    <span><strong>02</strong> · Añade una imagen</span>
                    <span><strong>03</strong> · Guarda tu carta</span>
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