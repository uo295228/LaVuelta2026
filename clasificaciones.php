<?php
declare(strict_types=1);
require_once 'php/controladorClasificaciones.php';
$controlador = new ControladorClasificaciones();
$contenidoMain = $controlador->obtenerContenidoMain();
?>

<!DOCTYPE HTML>

<html lang="es">
<head>
    <!-- Datos que describen el documento -->
    <meta charset="UTF-8" />
    <title>LaVuelta2026: Clasificaciones</title>

      <meta name="author" content="Lucas Ley Berbén" />
    <meta name="description" content="Documento clasificaciones.html del proyecto LaVuelta2026" />

    <meta name ="viewport" content ="width=device-width, initial-scale=1.0" />

    <!--Enlace a las hojas de estilo-->
    <link rel="stylesheet" type="text/css" href="estilo/estilo.css" />
    <link rel="stylesheet" type="text/css" href="estilo/layout.css" />
     <link rel="icon" href="multimedia/favicon.ico"/>
     <script defer src="js/menu.js"></script>
     <script defer src="js/buscador.js"></script>
</head>

<body>
      <header>
  <h1><a href="index.html" title="Página principal de LaVuelta2026">LaVuelta2026</a></h1>
  <button type="button" aria-label="Abrir menú de navegación" aria-expanded="false">☰</button>
 
    <nav>
        <a href="index.html" title="Página de inicio del proyecto LaVuelta2026">Inicio</a>
        <a href="ciclista.html" title="Información detallada sobre el ciclista asignado">Ciclista</a>
        <a href="equipo.html" title="Información sobre el equipo ciclista">Equipo</a>
        <a href="etapa.html" title="Datos técnicos y recorrido de la etapa">Etapa</a>
        <a href="meteorologia.html" title="Información meteorológica de la carrera">Meteorología</a>
        <a href="clasificaciones.php" title="Tablas de clasificaciones oficiales" aria-current="page">Clasificaciones</a>
        <a href="juegos.html" title="Juego de preguntas interactivo sobre la etapa">Juegos</a>
        <a href="ayuda.html" title="Documentación de ayuda y navegación">Ayuda</a>
    </nav>
</header>
<!-- Herramientas -->
<div>
    <search aria-label="Buscador">
        <label for="busqueda">
            <img src="multimedia/buscador.png" alt="icono lupa" width="16" height="16" />
        </label>
        <input type="search" id="busqueda" aria-label="Buscar" placeholder="Buscar..." />
    </search>
    <a href="php/admin.php" title="Zona privada de administración">
        <img src="multimedia/admin.png" alt="icono admin" width="16" height="16" />
        Admin
    </a>
</div>
<nav aria-label="migas">
    <ol>
        <li><a href="index.html" title="Volver al inicio">Inicio</a></li>
        <li>|</li>
        <li>Clasificaciones</li>
    </ol>
</nav>



<main>
<?= $contenidoMain ?>
</main>

  <footer>
  <p>Lucas Ley Berbén</p>
  <address>
    <a href="mailto:UO295228@uniovi.es">UO295228@uniovi.es</a>
  </address>
</footer>  
</body>
</html>