<?php
include_once 'metodos.php';
include_once 'vista_confirmacion_reserva.php'; 
if (empty($_POST)) {
    $errores[] = "Debe indicar un destino.";
    $pantallazo = [];
    $promo = [];
} else if (isset($_POST['fecha'])) { //para saber si existe una variable para saber a que funcion van los datos que entran.
    $pantallazo = buscar_vuelos($_POST['destino'], $_POST['fecha'], $viajes);
    $promo = [];
} else {
    $promo = buscar_promociones($lista_promociones, $_POST['destino']);
    $pantallazo = [];
}
include "vista/agenciaViajes.php";
