<?php
require_once __DIR__ . '/modelo/Reserva.php';
require_once __DIR__ . '/session.php'; 
?>
<?php


// recibir del formulario (Temporal)
$nombre_recibido = $_POST['nombre']; 

// guardar en la Sesión (Eterno), variable
$_SESSION['nombre_usuario'] = $nombre_recibido;

echo "¡Guardado! , " . $_SESSION['nombre_usuario'];
?>
<?php
include_once __DIR__.'/modelo/Usuario.php';
include_once __DIR__.'/metodos.php';
// recepcion_datos.php

// Verificar envio del formulario (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // se usa el nombre asignado en la vista para los datos de entrada(nombre, vuelo, dia_hora)
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $rut = $_POST['rut'] ?? '';
    $email= $_POST['email'] ?? '';
    $vuelo = $_POST['vuelo'] ?? '';
    $dia = $_POST['dia'] ?? '';
    $hora= $_POST['hora'] ?? '';
    $cantidad= $_POST['cantidad'] ?? '';
    $hotel= $_POST['hotel'] ?? '';

    // Array para guardar errores
    $errores = [];


    // Validación del Nombre
    if (empty($nombre)) {
        $errores[] = "El campo nombre es obligatorio.";
    }

    // Validación del Vuelo agregando reglas propias
    if (empty($vuelo)) {
        $errores[] = "Debe indicar un destino.";
    }
    // Validación del Vuelo agregando reglas propias
    if (empty($apellido)) {
        $errores[] = "Debe indicar un apellido.";
    }
    // Validación del Vuelo agregando reglas propias
    if (empty($rut)) {
        $errores[] = "Debe indicar un rut.";
    }
    // Validación del Vuelo agregando reglas propias
    //if (empty($hora)) {
    //    $errores[] = "Debe indicar una hora.";
    //}
    $reserva=new Reserva( null, $hotel, $vuelo,  $_SESSION['id_usuario']);
    $reserva->crear();
    //  decisiones
    if (count($errores) > 0) {
        // SI HAY ERRORES:
        echo "<h1> hubo problemas:</h1>";
        foreach ($errores as $error) {
            echo "<p style='color:red'>- $error</p>";
        }
        echo "<a href='vista_formulario.php'>Volver al formulario</a>";
        return;
    } else {
        $usuario=new Usuario($nombre,$apellido,$rut,$email,$vuelo,$dia);
        $viaje= new Vuelo();
        $viaje->leer($vuelo);
       // $total=venta($viaje,$usuario,$cantidad);//argumento
    include __DIR__.'/vista/vista_confirmacion_reserva.php';
    }
} else {
    // Si alguien intenta entrar directo a esta página sin llenar el formulario
    header("Location: vista_formulario.php");
    exit();
}
// Validar el email

if (empty($_POST['email'])) {

    $emailError = "El campo email es obligatorio";
} elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {

    $emailError = "El formato del email es inválido";
}


