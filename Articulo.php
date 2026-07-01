<?php

    require_once 'Conexion.php';

    class Articulo {
        public $idproducto;
        public $descripcion;
        public $fecha_adquisicion;
        public $cantidad;
        public $precio;
        public $total;

        public function __construct($idproducto,$descripcion,$fecha_adquisicion,
        $cantidad,$precio,$total) {
            $this->idproducto = $idproducto;
            $this->descripcion = $descripcion;
            $this->fecha_adquisicion = $fecha_adquisicion;
            $this->cantidad = $cantidad;
            $this->precio = $precio;
            $this->total = $total;
        }
    }
?>