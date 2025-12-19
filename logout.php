<?php
require_once __DIR__ . '/session.php'; 
unset($_SESSION['nombre_usuario']);

?>



<?php
// logout.php (SOLO DESTRUIR)
session_start();

// Borrar variables
$_SESSION = array();

// Borrar cookie 
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir sesión
session_destroy();

// sale
header("Location: index.php");
exit();
?>