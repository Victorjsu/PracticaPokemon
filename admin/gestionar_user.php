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
        <!--MENU-->
        <?php include('menu.php'); ?>
    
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
