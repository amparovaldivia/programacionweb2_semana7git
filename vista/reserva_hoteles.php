<?php

require_once __DIR__ . '/../session.php'; 
include_once __DIR__ . '/../modelo/Reserva.php'; 
?>

<html>

<body>

	<h1 class="text-left">Cantidad de reservas por hotel</h1>
	<?php 
	$reserva = new Reserva();
	$hoteles = $reserva->leer_hoteles_mas_reservados();
	foreach($hoteles as $hotel) {
		echo '<p>' . $hotel->nombre . ', tiene ' . $hotel->cantidad_reservas .' reservas</p>';
	}
	?>
	<a href="index.php" class='btn btn-primary '>salir</a>
</body>

</html>