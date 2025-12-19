<?php
// --- BLOQUE 1: SEGURIDAD (Línea 1) ---
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/Base_de_datos.php';
require_once __DIR__ . '/Hotel.php';
?>
<?php
class Reserva
{
    public $idresrvas;
    public $hotel_idhotel;
    public $Vuelo_idViaje;
    public $Usuario_idUsuario;
    public $id;
    public $bd;

    public function __construct($idresrvas = null, $hotel_idhotel = null, $Vuelo_idViaje = null, $Usuario_idUsuario = null)
    {
        $this->idresrvas = $idresrvas;
        $this->hotel_idhotel = $hotel_idhotel;
        $this->Vuelo_idViaje = $Vuelo_idViaje;
        $this->Usuario_idUsuario = $Usuario_idUsuario;
        $this->bd = new Base_de_datos();
    }
    public function crear()
    {
        $query = 'INSERT INTO reservas(hotel_idhotel,Vuelo_idViaje , Usuario_idUsuario) values(?,?,?)'; //metodo preparado, recibe datos, para evitar injeccion de querys.
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $stmt->bind_param('iii', $this->hotel_idhotel, $this->Vuelo_idViaje, $this->Usuario_idUsuario);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló
    }

    public function leer($idresrvas)
    {
        $query = 'SELECT * FROM reservas where idresrvas = ?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';
            return false;
        }
        $stmt->bind_param('i', $idresrvas);
        $resultado = $stmt->execute();
        $resultado_leer = $stmt->get_result();
        while ($fila = $resultado_leer->fetch_asoc()) {
            $this->id = $fila['idresrvas'];
            $this->hotel_idhotel = $fila['hotel_idhotel '];
            $this->Vuelo_idViaje = $fila['Vuelo_idViaje'];
            $this->Usuario_idUsuario = $fila['Usuario_idUsuario'];
        }
        $stmt->close();
    }
    public function update()
    {
        $query = 'UPDATE FROM reservas set hotel_idhotel=?,Vuelo_idViaje=?,Usuario_idUsuario=? where idresrvas=?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $stmt->bind_param('iiii', $this->hotel_idhotel, $this->Vuelo_idViaje, $this->Usuario_idUsuario, $this->id);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló
    }
    public function delete()
    {
        $query = 'DELETE FROM reservas where idresrvas=?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $stmt->bind_param('i', $this->id);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló

    }
    public function leer_hoteles_mas_reservados()
    {
        $query = 'SELECT hotel.*, count(*) as cantidad_reservas FROM reservas INNER join hotel on reservas.hotel_idhotel=hotel.idhotel group by reservas.hotel_idhotel';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';
            return false;
        }
        $resultado = $stmt->execute();
        $resultado_leer = $stmt->get_result();

        $hoteles_guardados = [];
        while ($fila = $resultado_leer->fetch_assoc()) {
            $nuevo_hotel = new Hotel();
            $nuevo_hotel->id = $fila['idhotel'];
            $nuevo_hotel->nombre = $fila['nombre'];
            $nuevo_hotel->precio = $fila['precio'];
            $nuevo_hotel->direccion = $fila['direccion'];
            $nuevo_hotel->disponibles = $fila['disponibles'];
            $nuevo_hotel->cantidad_reservas = $fila['cantidad_reservas'];
            $hoteles_guardados[] = $nuevo_hotel;
        }
        $stmt->close();
        return $hoteles_guardados;
    }
}


?>

    
    
    
