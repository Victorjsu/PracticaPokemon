<nav class="navegacion" aria-label="Navegación principal">
    <a class="enlace-nav activo" href="inicioAdmin.php">Inicio</a>

    <div class="desplegable">
        <button class="boton-desplegable" type="button" aria-haspopup="true">
            Cartas Pokémon <span class="flecha" aria-hidden="true">▾</span>
        </button>
        <div class="submenu">
            <a href="cartas.php">Consultar colección</a>
            <a href="crear_carta.php">Subir carta</a>
            <a href="modificar_carta.php">Modificar carta</a>
            <a href="eliminar_carta.php">Eliminar carta</a>
        </div>
    </div>

    <div class="desplegable">
        <button class="boton-desplegable" type="button" aria-haspopup="true">
            Noticias <span class="flecha" aria-hidden="true">▾</span>
        </button>
        <div class="submenu">
            <a href="noticiasAdmin.php">Ver noticias</a>
            <a href="subir_noticia.php">Subir noticias</a>
        </div>
    </div>
    
    <a class="enlace-nav" href="gestionar_user.php">Gestionar usuario</a>

    <a class="enlace-cerrar" href="../includes/cerrar_sesion.php">Cerrar sesión <span aria-hidden="true">↗</span></a>
</nav>