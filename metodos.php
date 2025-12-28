<?php
include_once __DIR__.'/modelo/Promocion.php';
include_once __DIR__.'/modelo/Hotel.php';
include_once __DIR__.'/modelo/Usuario.php';
include_once __DIR__.'/modelo/Vuelo.php';


/*$viajes = [
    new Viaje('arica','lunes','0700',45,150000),
    new Viaje('arica','lunes','0900',45,150000),
    new Viaje('arica','lunes','1100',45,150000),
    new Viaje('arica','lunes','1300',45,150000),
    new Viaje('arica','lunes','1500',45,150000),
    new Viaje('arica','lunes','1700',45,150000),
    new Viaje('arica','lunes','1900',45,150000),
    new Viaje('arica','lunes','2000',45,150000),
    new Viaje('arica','lunes','2200',45,150000),
    new Viaje('arica','lunes','2400',45,150000),
    new Viaje('arica','martes','0700',45,150000),
    new Viaje('arica','martes','0900',45,150000),
    new Viaje('arica','martes','1100',45,150000),
    new Viaje('arica','martes','1300',45,150000),
    new Viaje('arica','martes','1500',45,150000),
    new Viaje('arica','martes','1700',45,150000),
    new Viaje('arica','martes','1900',45,150000),
    new Viaje('arica','martes','2000',45,150000),
    new Viaje('arica','martes','2200',45,150000),
    new Viaje('arica','martes','2400',45,150000),

    new Viaje('arica','miercoles','0700',45,150000),
    new Viaje('arica','miercoles','0900',45,150000),
    new Viaje('arica','miercoles','1100',45,150000),
    new Viaje('arica','miercoles','1300',45,150000),
    new Viaje('arica','miercoles','1500',45,150000),
    new Viaje('arica','miercoles','1700',45,150000),
    new Viaje('arica','miercoles','1900',45,150000),
    new Viaje('arica','miercoles','2000',45,150000),
    new Viaje('arica','miercoles','2200',45,150000),
    new Viaje('arica','miercoles','2400',45,150000),

    new Viaje('arica','jueves','0700',45,150000),
    new Viaje('arica','jueves','0900',45,150000),
    new Viaje('arica','jueves','1100',45,150000),
    new Viaje('arica','jueves','1300',45,150000),
    new Viaje('arica','jueves','1500',45,150000),
    new Viaje('arica','jueves','1700',45,150000),
    new Viaje('arica','jueves','1900',45,150000),
    new Viaje('arica','jueves','2000',45,150000),
    new Viaje('arica','jueves','2200',45,150000),
    new Viaje('arica','jueves','2400',45,150000),

    new Viaje('arica','viernes','0700',45,150000),
    new Viaje('arica','viernes','0900',45,150000),
    new Viaje('arica','viernes','1100',45,150000),
    new Viaje('arica','viernes','1300',45,150000),
    new Viaje('arica','viernes','1500',45,150000),
    new Viaje('arica','viernes','1700',45,150000),
    new Viaje('arica','viernes','1900',45,150000),
    new Viaje('arica','viernes','2000',45,150000),
    new Viaje('arica','viernes','2200',45,150000),
    new Viaje('arica','viernes','2400',45,150000),   

    new Viaje('arica','sabado','0700',45,150000),
    new Viaje('arica','sabado','0900',45,150000),
    new Viaje('arica','sabado','1100',45,150000),
    new Viaje('arica','sabado','1300',45,150000),
    new Viaje('arica','sabado','1500',45,150000),
    new Viaje('arica','sabado','1700',45,150000),
    new Viaje('arica','sabado','1900',45,150000),
    new Viaje('arica','sabado','2000',45,150000),
    new Viaje('arica','sabado','2200',45,150000),
    new Viaje('arica','sabado','2400',45,150000),

    new Viaje('arica','domingo','0700',45,150000),
    new Viaje('arica','domingo','0900',45,150000),
    new Viaje('arica','domingo','1100',45,150000),
    new Viaje('arica','domingo','1300',45,150000),
    new Viaje('arica','domingo','1500',45,150000),
    new Viaje('arica','domingo','1700',45,150000),
    new Viaje('arica','domingo','1900',45,150000),
    new Viaje('arica','domingo','2000',45,150000),
    new Viaje('arica','domingo','2200',45,150000),
    new Viaje('arica','domingo','2400',45,150000),
];*/

$fecha=['2025-12-09', '2025-12-10','2025-12-11','2025-12-12','2025-12-15'];
//  los patrones.
$dias_semana = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
$horas_salida = ['07:00', '09:00', '11:00', '13:00', '15:00', '17:00', '19:00', '20:00', '22:00', '24:00'];
$lista_promociones = [
    new Promocion('santiago','iquique', '2025-12-20','07:00', 15,288000 ),
    new Promocion('santiago','la serena', '2025-12-20','07:00', 20, 300000),
    new Promocion('iquique','santiago', '2025-12-20', '07:00',10,288000)
];
// lista vacía.
$viajes = [];


// Bucles anidados.
foreach ($fecha as $dia) {
    foreach ($horas_salida as $hora) {

        $viajes[] = new Vuelo('santiago','arica', $dia, $hora, 45, 150000);
    }
    foreach ($horas_salida as $hora) {

        $viajes[] = new Vuelo('santiago','iquique', $dia, $hora, 45, 100000);
    }
    foreach ($horas_salida as $hora) {

        $viajes[] = new Vuelo('santiago','la serena', $dia, $hora, 45, 80000);
    }
    foreach ($horas_salida as $hora) {

        $viajes[] = new Vuelo('santiago','santiago', $dia, $hora, 45, 80000);
    }
}

function buscar_vuelos($destino, $fecha, $viajes)
{
    $vuelos_encontrados = [];
    foreach ($viajes as $viaje) {
        if ($viaje->destino == $destino && $viaje->fecha == $fecha) {
        $vuelos_encontrados[] = $viaje;
        }
    }
    return $vuelos_encontrados;
}
/** 
* esta funcion sirve para que con el foreach recorre el array viajes para encontrar el vuelo por hora.
* @param $destino es el vuelo que estas buscando.
* @param $fecha es el dia que se quiere encontrar vuelo
* @param $hora es la hora de viaje
* @param $viajes array donde estan los destinos.
* @return retorna el viaje encontrado o null si no lo encontro.
*/
function buscar_vuelos_hora($destino, $fecha, $hora, $viajes)
{
    
    foreach ($viajes as $viaje) {
        if ($viaje->destino == $destino && $viaje->hora == $hora && $viaje->fecha == $fecha) {
            return $viaje;
        }
    }
    return null;
}
function buscar_promociones($promociones, $destino_buscado)
{
    $promociones_encontradas = [];
    foreach ($promociones as $promo_individual) {
        if ($promo_individual->destino == $destino_buscado) {
            $promociones_encontradas[] = $promo_individual;
        }
    }
    return $promociones_encontradas;
}

function venta($vuelos_encontrados,$usuario,$cantidad_pasajeros){
    $total_boleta=$vuelos_encontrados->precio*$cantidad_pasajeros;
    $vuelos_encontrados->agregar_reserva($usuario);
    
    return $total_boleta;
}
