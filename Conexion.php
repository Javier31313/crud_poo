<?php

    class DataBase {

        private $host = 'localhost';
        private $user = 'root';
        private $pass = 'root';
        private $db = 'inventariodb';
        public $conexion;
        
        public function __construct() {

            $this->conexion = new mysqli($this->host,$this->user,
            $this->pass,$this->db);

            if($this->conexion->connect_error) {
                die('Conexion fallida' . $this->$conexion->connect_error);
            }
        }
    }
?>