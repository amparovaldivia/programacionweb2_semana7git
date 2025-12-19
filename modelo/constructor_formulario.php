
<!--  Constructor de creación propia del formulario,formulario php, el usuario no la ve.-->

<?php
class Formulario // constructor formulario.
{
    //public function inicio($action, $method = 'post')
    //{
    //    echo '<form action="' . htmlspecialchars($action) . '" method="' . htmlspecialchars($method) . '">';
    //}
    // Agregando un ID al formulario y el evento onsubmit
    public function inicio($action, $method = 'post', $id = 'form1')
    {
        // Agregando 'onsubmit="return validar()"' para que llame a JS antes de enviar
        echo '<form id="' . htmlspecialchars($id) . '" action="' . htmlspecialchars($action) . '" method="' . htmlspecialchars($method) . '" onsubmit="return validarEmail()">';
    }

    public function titulo($texto)
    {
        echo '<h1>' . htmlspecialchars($texto) . '</h1>';
    }

    public function campoTexto($nombre, $etiqueta, $atributos = [])
    {
        echo '<div>';
        echo '<label for="' . htmlspecialchars($nombre) . '">' . htmlspecialchars($etiqueta) . '</label>';
        echo '<input type="text" name="' . htmlspecialchars($nombre) . '" id="' . htmlspecialchars($nombre) . '"';
        foreach ($atributos as $clave => $valor) {
            echo ' ' . htmlspecialchars($clave) . '="' . htmlspecialchars($valor) . '"';
        }
        echo '></div>';
    }

    public function botonEnvio($texto)
    {
        echo '<input type="submit" value="' . htmlspecialchars($texto) . '">';
    }
    // --- FUNCIÓN PARA LISTAS DESPLEGABLES (SELECT) boton con scroll para select ---
    // $opciones debe ser un array tipo: [ id => "Texto a mostrar" ]
    public function campoSelect($nombre, $etiqueta, $opciones = [], $atributos = [])
    {
        echo '<div>';
        echo '<label for="' . htmlspecialchars($nombre) . '">' . htmlspecialchars($etiqueta) . '</label>';
        
        // Inicio del select
        echo '<select name="' . htmlspecialchars($nombre) . '" id="' . htmlspecialchars($nombre) . '"';
        foreach ($atributos as $clave => $valor) {
            echo ' ' . htmlspecialchars($clave) . '="' . htmlspecialchars($valor) . '"';
        }
        echo '>'; // Cierre de la etiqueta de apertura select
        
        // Opción por defecto
        echo '<option value="">-- Seleccione una opción --</option>';

        // Ciclo para crear las opciones dinámicas
        foreach ($opciones as $valor => $texto) {
            echo '<option value="' . htmlspecialchars($valor) . '">' . htmlspecialchars($texto) . '</option>';
        }

        echo '</select></div>';
    }

    public function fin()
    {
        echo '</form>';
    }
}
