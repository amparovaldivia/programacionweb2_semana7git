<?php
// --- BLOQUE 1: SEGURIDAD (Línea 1) ---
require_once __DIR__ . '/../session.php'; 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="vista/agenciaViajes.css">
    <title>Agencia de Viajes</title>
</head>
<header style="background-color: #333; color: white; padding: 10px;">
    <!--<form onsubmit="manejarLogin(event)" method="post">
        <input type="text" name="nombre" id="nombre" placeholder="name">
        <input type="text" name="contraseña" id="password" placeholder='contraseña'>
        <button type="submit">Iniciar Sesión</button>
        <button onclick="cambiar_nombre(this)">Login</button>
        <!--<form action="login.html" method="post">metodo post ingresar datos-->
    <!--<input type="text" name="usuario"> usuario ingresa nombre-->
    <!-- <input type="password" password="contraseña">-->
    <!--<form action="bienvenida.php" method="POST">-->

    <h1>Agencia de Viajes</h1>
    <h2 style="color: tomato;">Para reservar registrese</h2>
    <a href="vista/vista_formulario.php">Registrese</a>
    <!--<div
        <ul class="titulo">
            <li class='lista' onclick="seleccionar_ciudad(this)">iquique</li>
            <li class="lista" onclick="seleccionar_ciudad(this)">la serena</li>
            <li class='lista' onclick="seleccionar_ciudad(this)">santiago</li>
        </ul>
        <img id="imagen" src="">
    </div>-->
    
    
    <?php
// vista/header.php

// 1. Lógica Visual: Contar qué hay en la mochila
// (No importa dónde se hizo la venta, aquí solo contamos)
$cantidad_en_carrito = 0;
if (isset($_SESSION['carrito'])) {
    $cantidad_en_carrito = count($_SESSION['carrito']);
}
?>


    <nav style="display: flex; justify-content: space-between;">
        
        <div>
            <a href="../index.php" style="color: white; margin-right: 15px;">Inicio</a>
            <a href="agenciaViajes.php" style="color: white;">Catálogo</a>
        </div>

        <div>
            <span style="font-size: 20px;">🛒</span>
            
            <?php if ($cantidad_en_carrito > 0): ?>
                <span style="background-color: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 12px;">
                    <?php echo $cantidad_en_carrito; ?>
                </span>
            <?php endif; ?>

            <span style="margin-left: 10px;">
                Hola, <?php echo $_SESSION['nombre_usuario'] ?? 'Invitado'; ?>
            </span>
        </div>
    </nav>

    <ul class="titulo">
        <li class='lista'><a href="?ciudad=iquique">Iquique</a></li>
        <li class='lista'><a href="?ciudad=la_serena">La Serena</a></li>
        <li class='lista'><a href="?ciudad=santiago">Santiago</a></li>
    </ul>
    <?php
    //Verifica si alguien hizo clic (si viene 'ciudad' en la URL)
    if (isset($_GET['ciudad'])) {
        $ciudad_seleccionada = $_GET['ciudad'];

    
        $ruta_imagen = $ciudad_seleccionada . ".png";
    } else {
        // Imagen por defecto si nadie ha hecho clic
        $ruta_imagen = "default.png";
    }
    ?>

    <div class="marco-foto">
        <img id="imagen" src="vista/<?php echo $ruta_imagen; ?>" alt="Foto destino">
    </div>
</header>

<body>
    <?php
    function mostrarOfertaEspecial($mensaje)
    {
        echo "<script>";
        echo "alert('¡OFERTA ESPECIAL: " . $mensaje . " ');";
        echo  "</script>";
    }
    mostrarOfertaEspecial('Revise las ofertas especiales');

    ?>
    <form method="post" action="#">
    <div class="search-container">
        <input type="text" id="destination" placeholder="Destino" name="destino">
        <input type="date" id="travel-date" name="fecha">
        <input type='submit' value='buscar'>
    </div>
    </form>
    <div id="results-container">
        <!—Los resultados de la búsqueda se mostrarán aquí -->
        <?php
        foreach ($pantallazo ??[] as $pantalla){
            echo $pantalla->destino. ' '.$pantalla->fecha. ' ' .$pantalla->hora. ' ' .$pantalla->numero_asientos. ' '.$pantalla->precio. ' <br>';
            

        }
        ?>
    </div>
    <select id="ofertas_especiales">
        <option value="">Selecciona un destino de ofertas_especiales</option>

    </select>
    <div class="paquetes">
        <ol>
            <li> arica</li>
            <li>iquique</li>
            <li>la serena</li>
            <li>santiago</li>
        </ol>
        <form method="post" action="#">
        <input type="text" id="package-destination" placeholder="Destino Paquete" name="destino">
        <input type="submit" value="buscar Promoción" >
        <p id="mostrar"></p>
        </form>
        <?php
        foreach ($promo ??[] as $promito){
            echo '<p>'.$promito->destino. ' '.$promito->fecha. ' ' .$promito->hora. ' ' .$promito->numero_asientos. ' '.$promito->precio. '</p>';
        }
        ?>
    </div>
    <!--<script src="agenciaViajes.js"></script>-->
    
</body>

</html>