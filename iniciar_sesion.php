<?php
// --- BLOQUE 1: SEGURIDAD (Línea 1) ---

require_once __DIR__ . '/modelo/Usuario.php';
?>
<html>

<body>
    <h1 class="text-left">Buen Día, inicie sesión Agencia de Viajes</h1>
    <form action='#' method="POST">
        <input type="text" name="email" placeholder="email">
        <input type="password" name="password" placeholder="Contraseña">
        <button type="submit">Ingresar</button>
    </form>

    <?php
    if (empty($_POST)) {
        return;
    }
    session_start();
    $_SESSION['email'] = $_POST["email"];
    $_SESSION['password'] = $_POST["password"];
    //aqui se modificara el log in para insertar java script pedido.
    $cliente=new Usuario();
    $cliente->leer($_POST['email']);

    //if ($_SESSION['email'] == 'Amparo' && $_SESSION['password'] == '1234')
    if ( !empty($_POST) && $cliente->getEmail()==$_POST['email'] && $cliente->password==$_POST["password"]) 
    {


        // Esta es la variable que busca 'session.php'
        $_SESSION['usuario_validado'] = true;
        $_SESSION['email_usuario'] = $_SESSION['email'];
        $_SESSION['id_usuario']=$cliente->id;
        $_SESSION['nombre_usuario']=$cliente->getNombre();
        // Regenerar ID por seguridad 
        session_regenerate_id(true);

        // Redirigir a la zona privada
        header("Location: index.php");
        exit();
    } else {

        // Devuelve al login con error
        echo '<h1 style="color: tomato;">Error en usuario password</h1>';
    }
    ?>

    <a href="index.php" class='btn btn-primary '>salir</a>
</body>

</html>