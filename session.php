<?php
// seguridad.php (El Módulo)

// Iniciar sesión (o recuperarla)
session_start();
//$_SESSION = array();


// Configuración de la cookie de sesión "Blindada"
$parametros_cookie = [
    'lifetime' => 0,           // tiempo de duracion, se puede configurar en segundos por ejemplo $un_mes = 60 * 60 * 24 * 30; 'lifetime' => $un_mes,
    'path'     => '/',         // Funciona en toda la web
    'domain'   => 'tienda.com',
    'secure'   => true,        //  Solo viaja por HTTPS (Encriptado)
    'httponly' => true,        //  JavaScript no puede tocarla (Anti-Hackers)
    'samesite' => 'Strict'     // Protege contra ataques de sitios cruzados
];


// Verificar si existe la variable de usuario
if (!isset($_SESSION['id_usuario'])) {
    // si no existe.
    // va al login.
    header("Location: /tareasweb2_agenciaviajes_php/iniciar_sesion.php");
    exit(); // se detiene.
}

// si existe el usuario el código sigue y deja cargar la página.
?>
