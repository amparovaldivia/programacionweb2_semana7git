<?php
// --- BLOQUE 1: SEGURIDAD (Línea 1) ---
require_once __DIR__ . '/../session.php'; 
?>
<?php
include_once __DIR__.'/Vuelo.php';
class Promocion extends Vuelo{
    public $precio_oferta;

    public function __construct($origen,$destino, $fecha, $hora, $numero_asientos, $precio_oferta)

    {
        $this->precio_oferta=$precio_oferta;
        return parent::__construct($origen,$destino, $fecha, $hora, $numero_asientos, $precio_oferta); 
        
    }
}
?>