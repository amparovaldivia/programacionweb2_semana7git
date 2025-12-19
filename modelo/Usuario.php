<?php
// --- BLOQUE 1: SEGURIDAD (Línea 1) ---

require_once __DIR__ . '/Base_de_datos.php';
?>
<?php
class Usuario
{
    private $nombre;
    private $apellido;
    private $rut;
    private $email;
    private $vuelo;
    private $dia_hora;
    public $carrito;
    public $password;
    public $id;
    private $bd;

    public function __construct($nombre = null, $apellido = null, $rut = null, $email = null, $vuelo = null, $dia_hora = null, $password=null)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->rut = $rut;
        $this->email = $email;
        $this->vuelo = $vuelo;
        $this->dia_hora = $dia_hora;
        $this->carrito = [];
        $this->password = $password;
        $this->bd = new Base_de_datos();
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getApellido()
    {
        return $this->apellido;
    }
    public function getRut()
    {
        return $this->rut;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getVuelo()
    {
        return $this->vuelo;
    }
    public function getDia_hora()
    {
        return $this->dia_hora;
    }
    public function getcarrito()
    {
        return $this->carrito;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function setVuelo($vuelo)
    {
        $this->vuelo = $vuelo;
    }
    public function setDia_hora($dia_hora)
    {
        $this->dia_hora = $dia_hora;
    }
    public function agregarAlCarrito($item)
    {
        $this->carrito[] = $item;
    }
    public function crear()
    {
        $query = 'INSERT INTO usuario(nombre,apellido,rut , email , vuelo, dia_hora,  carrito, password) values(?,?,?,?,?,?,?,?)'; //metodo preparado, recibe datos, para evitar injeccion de querys.
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $carritoTexto = json_encode($this->carrito);
        $stmt->bind_param('ssssisss', $this->nombre, $this->apellido, $this->rut, $this->email, $this->vuelo, $this->dia_hora, $carritoTexto, $this->password);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló
    }

    public function leer($email)
    {
        $query = 'SELECT * FROM usuario where email like ?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';
            return false;
        }
        $stmt->bind_param('s', $email);
        $resultado = $stmt->execute();
        $resultado_leer = $stmt->get_result();
        while ($fila = $resultado_leer->fetch_assoc()) {
            $this->id = $fila['idUsuario'];
            $this->nombre = $fila['nombre'];
            $this->apellido = $fila['apellido'];
            $this->rut = $fila['rut'];
            $this->email = $fila['email'];
            $this->vuelo = $fila['vuelo'];
            $this->dia_hora = $fila['dia_hora'];
            $this->carrito = $fila['carrito'];
            $this->password = $fila['password'];
        }
        $stmt->close();
    }
    public function update()
    {
        $query = 'UPDATE FROM usuario set nombre=?,apellido=?,rut=? , email=? , vuelo=?, dia_hora=?,  carrito=?, password=? where idUsuario=?';
        $coneccion = $this->bd->getconeccion();
        $stmt = $coneccion->prepare($query);
        if ($stmt == false) {
            echo 'funcion mal preparada';

            return false;
        }
        $carritoTexto = json_encode($this->carrito);
        $stmt->bind_param('ssssisssi', $this->nombre, $this->apellido, $this->rut, $this->email, $this->vuelo, $this->dia_hora, $carritoTexto, $this->password, $this->id);
        $resultado = $stmt->execute();

        $stmt->close();
        return $resultado; // Devuelve true si guardó, false si falló
    }
    public function delete()
    {
        $query = 'DELETE FROM usuario where idUsuario=?';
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
