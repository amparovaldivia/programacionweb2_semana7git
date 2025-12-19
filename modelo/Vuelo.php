<?php
// --- BLOQUE 1: SEGURIDAD (Línea 1) ---
require_once __DIR__ . '/../session.php'; 
require_once __DIR__ . '/Base_de_datos.php';
?>

<?php
class Vuelo{
    public $origen;
    public $destino;
    public $fecha;
    public $hora;
    public $numero_asientos;
    public $precio;
    private $reservas;
    private $id;
    private $bd;

    public function __construct($origen=null,$destino=null,$fecha=null,$hora=null,$numero_asientos=null,$precio=null)
    {
        $this->origen=$origen;
        $this->destino=$destino;
        $this->fecha=$fecha;
        $this->hora=$hora;
        $this->numero_asientos=$numero_asientos;
        $this->precio=$precio;
        $this->reservas=[];
        $this->bd = new Base_de_datos();

    }
    public function getOrigen(){
        return $this->origen;
    }
    public function getReservas(){
        return $this->reservas;
    }
    public function getId(){
        return $this->id;
    }

    public function agregar_reserva($usuario){
        if ($this->numero_asientos > 0) {
        $this->reservas[]=$usuario;
        $this->numero_asientos = $this->numero_asientos - 1;
        
        return true;
    }
        else {
            
            // Si no quedan asientos, se avisa
            return false; // false fue un ERROR.
        }
    }  
    public function cancelacion_clientes($datos_clientes)
{
    unset($this->reservas[$datos_clientes]);

    return $datos_clientes;
}
public function crear()
    {
        $query = 'INSERT INTO vuelo(origen,destino,fecha , hora , numero_asientos, precio,  reservas) values(?,?,?,?,?,?,?)'; //metodo preparado, recibe datos, para evitar injeccion de querys.
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $stmt->bind_param('ssssiis', $this->origen, $this->destino, $this->fecha, $this->hora, $this->numero_asientos, $this->precio, $this->reservas);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló
    }

    public function leer($idViaje)
    {
        $query = 'SELECT * FROM vuelo where idviaje = ?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';
            return false;
        }
        $stmt->bind_param('i', $idViaje);
        $resultado = $stmt->execute();
        $resultado_leer = $stmt->get_result();
        while ($fila = $resultado_leer->fetch_assoc()) {
            $this->id = $fila['idViaje'];
            $this->origen= $fila['origen'];
            $this->destino = $fila['destino'];
            $this->fecha= $fila['fecha'];
            $this->hora = $fila['hora'];
            $this->numero_asientos = $fila['numero_asientos'];
            $this->precio = $fila['precio'];
            $this->reservas = $fila['reservas'];
        }
        $stmt->close();
    }
    public function leer_todos_los_vuelos()
    {
        $query = 'SELECT * FROM vuelo ';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';
            return false;
        }
        $resultado = $stmt->execute();
        $resultado_leer = $stmt->get_result();
        $viajes_guardados=[];
        while ($fila = $resultado_leer->fetch_assoc()) {
            $nuevo_viaje=new self();
            $nuevo_viaje->id = $fila['idViaje'];
            $nuevo_viaje->origen= $fila['origen'];
            $nuevo_viaje->destino = $fila['destino'];
            $nuevo_viaje->fecha= $fila['fecha'];
            $nuevo_viaje->hora = $fila['hora'];
            $nuevo_viaje->numero_asientos = $fila['numero_asientos'];
            $nuevo_viaje->precio = $fila['precio'];
            $nuevo_viaje->reservas = $fila['reservas'];
            $viajes_guardados[]=$nuevo_viaje;
            
        }

        $stmt->close();
        return $viajes_guardados;
    }
    public function update()
    {
        $query = 'UPDATE FROM vuelo set origen=?,destino=?,fecha=? , hora=? , numero_asientos=?, precio=?, reservas=?, where idViaje=?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $stmt->bind_param('ssssiis', $this->origen, $this->destino, $this->fecha, $this->hora, $this->numero_asientos, $this->precio, $this->reservas);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló
    }
    public function delete()
    {
        $query = 'DELETE FROM vuelo where idViaje=?';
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
}


?>