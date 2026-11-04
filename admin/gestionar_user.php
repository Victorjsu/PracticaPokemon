<?php include("../includes/sesionAdmin.php") ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokéPortal | Gestionar usuarios</title>
    <link rel="stylesheet" href="../css/estructura.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/gestionar_user.css">
</head>
<body>
    
    <div class="admin-bar">
        <span class="admin-dot"></span>
        <span>POKÉPORTAL · ÁREA DE ADMINISTRACIÓN</span>
    </div>
    <header class="cabecera">
        <a href="inicio.php" class="logo" aria-label="PokéPortal, inicio">
                <span class="pokeball" aria-hidden="true"></span>
                <span>Poké<span class="logo-rojo">Portal</span></span>
        </a>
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

    <main class="container">
        <section class="intro">
            <div class="intro-text">
                <p class="eyebrow">PANEL DE CONTROL</p>
                <h1>Gestionar <span>usuarios</span></h1>
                <p class="description">
                    Consulta los datos de las cuentas, gestiona sus cartas y controla
                    el acceso a PokéPortal.
                </p>
            </div>
            <div class="intro-mark" aria-hidden="true">
                <span></span>
            </div>
        </section>

        <!-- Usuarios ficticios para mostrar la maqueta -->
        <section class="user-grid" aria-label="Usuarios de ejemplo">
            <article class="user-card">
                <div class="user-info">
                    <div class="user-heading">
                        <h2>Ash25</h2>
                        <span class="status active-status"><span class="status-dot"></span>Activo</span>
                    </div>
                    <p>Cuenta de usuario</p>
                </div>
                <div class="actions">
                    <button type="button" class="btn btn-neutral">Ver datos</button>
                    <button type="button" class="btn btn-neutral">Gestionar cartas</button>
                    <button type="button" class="btn btn-block">Bloquear</button>
                </div>
            </article>

            <article class="user-card">
                <div class="user-info">
                    <div class="user-heading">
                        <h2>Misty10</h2>
                        <span class="status active-status"><span class="status-dot"></span>Activo</span>
                    </div>
                    <p>Cuenta de usuario</p>
                </div>
                <div class="actions">
                    <button type="button" class="btn btn-neutral">Ver datos</button>
                    <button type="button" class="btn btn-neutral">Gestionar cartas</button>
                    <button type="button" class="btn btn-block">Bloquear</button>
                </div>
            </article>

            <article class="user-card">
                <div class="user-info">
                    <div class="user-heading">
                        <h2>Brock01</h2>
                        <span class="status blocked-status"><span class="status-dot"></span>Bloqueado</span>
                    </div>
                    <p>Cuenta de usuario</p>
                </div>
                <div class="actions">
                    <button type="button" class="btn btn-neutral">Ver datos</button>
                    <button type="button" class="btn btn-neutral">Gestionar cartas</button>
                    <button type="button" class="btn btn-unblock">Desbloquear</button>
                </div>
            </article>
        </section>
    </main>

    <footer class="pie">
        <p><strong>PokéPortal</strong> · Tu colección Pokémon, a tu manera.</p>
        <p>© 2026 PokéPortal. Proyecto educativo DAW.</p>
    </footer>
</body>
</html>
