
<?php

class Conjunto {

    private $elementos;
    private $maximo;

    // Constructor
    public function __construct($maximo) {
        $this->elementos = array();
        $this->maximo = $maximo;
    }

    // Destructor
    public function __destruct() {
        unset($this->elementos);
    }

    // Mostrar conjunto
    public function __toString() {
        return "{" . implode(", ", $this->elementos) . "}";
    }

    // Incluir elemento
    public function incluir($elemento) {
        if (!$this->incluido($elemento) &&
            count($this->elementos) < $this->maximo) {

            $this->elementos[] = $elemento;
        }
    }

    // Comprobar si está incluido
    public function incluido($elemento) {
        return in_array($elemento, $this->elementos);
    }

    // Intersección
    public function interseccion($otro) {
        $nuevo = new Conjunto($this->maximo);

        foreach ($this->elementos as $elemento) {
            if ($otro->incluido($elemento)) {
                $nuevo->incluir($elemento);
            }
        }

        return $nuevo;
    }

    // Unión
    public function union($otro) {
        $nuevo = new Conjunto(
            $this->maximo + $otro->maximo
        );

        foreach ($this->elementos as $elemento) {
            $nuevo->incluir($elemento);
        }

        foreach ($otro->elementos as $elemento) {
            $nuevo->incluir($elemento);
        }

        return $nuevo;
    }

    // Diferencia
    public function diferencia($otro) {
        $nuevo = new Conjunto(
            $this->maximo + $otro->maximo
        );

        foreach ($this->elementos as $elemento) {
            if (!$otro->incluido($elemento)) {
                $nuevo->incluir($elemento);
            }
        }

        return $nuevo;
    }
}

?>
