<?php
// --- BLOQUE 1: SEGURIDAD (Línea 1) ---
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/Base_de_datos.php';
?>
<?php
class Hotel
{
    public $nombre;
    public $precio;
    public $direccion;
    public $disponibles;
    public $id;
    public $bd;
    public $cantidad_reservas;
    public $habitacion_basica; #atributo nuevo
    public $habitacion_estandar; #atributo nuevo
    public $habitacion_vip; #atributo nuevo

    public function __construct($nombre = null, $precio = null, $direccion = null, $disponibles = null,$habitacion_basica=null,$habitacion_estandar=null,$habitacion_vip=null)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->direccion = $direccion;
        $this->disponibles = $disponibles;
        $this->bd = new Base_de_datos();
        $this-> habitacion_basica=$habitacion_basica;
        $this -> habitacion_estandar=$habitacion_estandar;
        $this->habitacion_vip=$habitacion_vip;
    }

    public function crear()
    {
        $query = 'INSERT INTO hotel(nombre, precio, direccion, disponibles) values(?,?,?,?)'; //metodo preparado, recibe datos, para evitar injeccion de querys.
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $stmt->bind_param('sisi', $this->nombre, $this->precio, $this->direccion, $this->disponibles);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló
    }

    public function leer($id)
    {
        $query = 'SELECT * FROM hotel where idhotel = ?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';
            return false;
        }
        $stmt->bind_param('i', $id);
        $resultado = $stmt->execute();
        $resultado_leer = $stmt->get_result();
        while ($fila = $resultado_leer->fetch_asoc()) {
            $this->id = $fila['idhotel'];
            $this->nombre = $fila['nombre'];
            $this->precio = $fila['precio'];
            $this->direccion = $fila['direccion'];
            $this->disponibles = $fila['disponibles'];

        }
        $stmt->close();
    }
    public function lee_todos_los_hoteles()
    {
        $query = 'SELECT * FROM hotel ';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';
            return false;
        }
        
        $resultado = $stmt->execute();
        $resultado_leer = $stmt->get_result();
        $hoteles_guardados=[];
        while ($fila = $resultado_leer->fetch_assoc()) {
            $nuevo_hotel=new self();
            $nuevo_hotel->id = $fila['idhotel'];
            $nuevo_hotel->nombre = $fila['nombre'];
            $nuevo_hotel->precio = $fila['precio'];
            $nuevo_hotel->direccion = $fila['direccion'];
            $nuevo_hotel->disponibles = $fila['disponibles'];
            $hoteles_guardados[]=$nuevo_hotel;
        }
        $stmt->close();
        return $hoteles_guardados;
    }

    public function update()
    {
        $query = 'UPDATE FROM hotel SET nombre=?, precio=?, direccion=?, disponibles=? where idhotel=?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $stmt->bind_param('sisii', $this->nombre, $this->precio, $this->direccion, $this->disponibles, $this->id);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló
    }

    public function delete()
    {
        $query = 'DELETE FROM hotel where idhotel=?';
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