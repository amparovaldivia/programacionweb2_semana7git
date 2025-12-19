
<?php
// SEGURIDAD, Al ponerlo arriba del todo, si el usuario no tiene sesión, 
//el archivo session.php hará un header("Location: login.php") y el resto del HTML de abajo ni siquiera se cargará. Para la proteccion y seguridad.  
// Si no encuentra el ticket (la sesión), expulsará al login.
// Ajusta la ruta si el archivo está en otro lado.
require_once __DIR__ . '/../session.php';
require_once __DIR__.'/../modelo/Hotel.php';
require_once __DIR__.'/../modelo/Vuelo.php';
?>
<html>
<DOCTYPE html>
    <html lang="es">
    <!--lang=español-->

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>agenciaViajes</title>
        <link rel="stylesheet" type="text/css" href="vista_formulariocss.css">
        <style>
            input[ type="submit"] {
                font-style: oblique;
                color: red;
            }
        </style>
    </head> <!--encabezado, href indica ruta para css, type texto-->

    <body><!--cuando la sesión está abierta muestra "Hola,..." en la esquina. Eso le confirma al usuario que está logueado.-->
        <div style="background-color: #e3f9a7; padding: 10px; text-align: right;">
            Hola, <strong><?php echo $_SESSION['nombre_usuario']; ?></strong> |
            <a href="../logout.php" style="color: red; text-decoration: none;">Cerrar Sesión</a><!--puerta de salida para destruir la cookie cuando termine-->
        </div>
        <h1>formulario de reserva</h1>
        <?php
        require_once __DIR__ . '/../modelo/constructor_formulario.php'; // __DIR__ carpeta del archivo que se esta ejecutando, es para que lo encuentre.

        $vista = new Formulario();
        $vista->inicio("../recepcion_datos.php");
        $vista->campoTexto("nombre", "First_Name", ["maxlength" => "15", "style" => "text-transform:uppercase"]);
        $vista->campoTexto("apellido", "Second_name");
        $vista->campoTexto('email', 'Ingrese su Email:', ['id' => 'email', 'placeholder' => 'ejemplo@correo.com']);
        $vista->campoTexto("rut", "Rut");
        $objeto_vuelo=new Vuelo();
        $vuelos=$objeto_vuelo->leer_todos_los_vuelos();
        $vuelos_encontrados=[];
        foreach ($vuelos as $vuelo){
            $vuelos_encontrados[$vuelo->getId()]=$vuelo->origen . '/' .$vuelo-> destino. '/' .$vuelo->fecha;

        }
        $vista->campoSelect("vuelo", "vuelo", $vuelos_encontrados,["required" => "required", "placeholder" => "Ej: iquique, La serena, etc."]);
        $objeto_hotel=new Hotel();
        $hoteles=$objeto_hotel->lee_todos_los_hoteles();
        $hoteles_encontrados=[];
        foreach ($hoteles as $hotel){
            $hoteles_encontrados[$hotel->id]=$hotel->nombre;

        }
        $vista->campoSelect("hotel", "hotel", $hoteles_encontrados,["required" => "required", "placeholder" => "Ej: hotel cavancha"]);
        $vista->campoTexto('cantidad', 'cantidad');
        $vista->botonEnvio("Confirmar Reserva");
        $vista->fin();
        ?>

        <div>
            <a href="agenciaViajes.php" class='btn btn-primary '>salir</a>
        </div>
        <div>
            <a href="recepcion_datos.php" class='btn btn-primary '>ver reserva</a>
        </div>
        <!--Una vez que el usuario envía el formulario, la información de la reserva (nombre, vuelo, día, etc.) <br>
    debería procesarse y, lo más común, guardarse en una base de datos.-->
        <script>
            function validarEmail() {
                //  buscar el campo por el ID que tiene en PHP ('email')
                var campoEmail = document.getElementById("email");
                var valor = campoEmail.value;

                // Validaciones básicas
                if (valor === "") {
                    alert("El campo de correo no puede estar vacío.");
                    campoEmail.focus(); // Pone el cursor en el campo
                    return false; // detiene el envío del formulario
                }

                // Validación simple: debe tener arroba y punto.
                if (!valor.includes("@") || !valor.includes(".")) {
                    alert("Por favor, ingrese un correo electrónico válido (ej: nombre@dominio.com)");
                    campoEmail.focus();
                    return false; // detiene el envío
                }

                // Si pasa las pruebas, retorna true y el formulario se envia.
                return true;
            }
        </script>
    </body>

    </html>