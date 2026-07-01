<?php

    require_once 'Conexion.php';
    require_once 'Articulo.php';
    
    class ConexionHija extends DataBase {
        public function getRegistros() {
            $stmt = $this->conexion->prepare('SELECT * FROM articulo');
            $stmt->execute();
            $results = $stmt->get_result();
            $productos = [];
            foreach($results as $row)
                $productos[] = $row; //con esto vamos a iterar por cada registro
            return $productos;
        }

        public function guardar(Articulo $producto) {

            $stmt = $this->conexion->prepare('INSERT INTO articulo(
            descripcion, fecha_adquisicion, cantidad, precio, total)VALUES(?,?,?,?,?)');
            $stmt->bind_param('ssidd',$producto->descripcion, $producto->fecha_adquisicion, $producto->cantidad, $producto->precio, $producto->total);
            $stmt->execute();
            return $stmt;
        }

        public function editar(Articulo $producto) {
            $stmt = $this->conexion->prepare('UPDATE articulo SET 
            descripcion = ?, fecha_adquisicion = ?, cantidad = ?, 
            precio = ?, total = ? WHERE idproducto = ?');
            $stmt->bind_param('ssiddi', $producto->descripcion, $producto->fecha_adquisicion,
            $producto->cantidad, $producto->precio, $producto->total, $producto->idproducto);

            $stmt->execute();

            return $stmt;
        }

        public function eliminar($id) {
            $stmt = $this->conexion->prepare('DELETE FROM articulos WHERE idproducto = ? ');
            $stmt->bind_param('i',$id);
            $stmt->execute();
            return $this->conexion->query($stmt);
        }
    }

    
?>