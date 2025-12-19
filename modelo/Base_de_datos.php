<?php
class Base_de_datos
{
    private $nombre;
    private $hostname;
    private $username;
    private $password;
    private static $coneccion;

    public function __construct()
    {
        $this->nombre = 'agencia_de_viajes';
        $this->hostname = '127.0.0.1';
        $this->username = 'root';
        $this->password = 'root';
        if (!isset(self::$coneccion)) {
            self::$coneccion = new mysqli($this->hostname, $this->username, $this->password, $this->nombre);
            if (mysqli_connect_errno()) {
                echo 'error en coneccion de base de datos';
                die('error en coneccion de base de datos');
            }
        }
    }

    public function getconeccion()
    {
        return self::$coneccion;
    }
}
