<?php

require_once __DIR__ . '/../session.php'; 
include_once __DIR__ . '/../metodos.php'; 
?>

<html>

<body>

	<h1 class="text-left">Buen Día, su reserva es</h1>// <!--imprime en pantalla nombre,apellido, rut, hora-->
	<p><?php echo $nombre . " " . $apellido . " " . $rut . " " .$email . " " . $vuelo . " " . $dia. ' '. $hora. " " ; ?></p>
<?php
if (!isset($_SESSION['carrito'])){
$_SESSION['carrito']=[]; //variable carrito creada.
}

if ($vuelo == null ){
	echo '<p>El vuelo no ha sido encontrado</p>';
	exit();
}
$_SESSION['carrito'][]=$vuelo;

?>
	<a href="index.php" class='btn btn-primary '>salir</a>
</body>

</html>