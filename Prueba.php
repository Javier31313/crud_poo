<?php

    require_once 'Crud.php';
    require_once 'Articulo.php';

    //Instanciar el crud
    $crud = new ConexionHija();

    $prod = new Articulo('1','Monitor Samsung','2026-07-01',25,75,2000);
    $crud->guardar($prod);

    $prod->descripcion = 'Monitor Dell';
    $crud->editar($prod);
    echo json_encode($crud->getRegistros());

?>