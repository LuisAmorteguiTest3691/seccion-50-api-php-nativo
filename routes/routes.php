<?php

$arrayRutas = explode('/', $_SERVER['REQUEST_URI']);

if ( count(array_filter($arrayRutas)) == 0 ) {
    // cuando no se realiza ninguna peticion a la API
    $json = array(
        'detalle' => 'No encontrado'    
    );

    echo json_encode($json, true);
} else {
    // validar si solo viene con un parametro sin id
    if ( count(array_filter($arrayRutas))  == 1 ) {
         // Cuando se realiza una peticion a la API registro
        if ( array_filter($arrayRutas)[1] == 'registro' ) {
            $json = array(
                'detalle' => 'Desde registro'
            );

            echo json_encode($json, true);
        }

        // Cuando se realiza una peticion a la API cursos
        if ( array_filter($arrayRutas)[1] == 'cursos' ) {
            $json = array(
                'detalle' => 'Desde cursos'
            );

            echo json_encode($json, true);
        } 
    } else {
        // cuando solo se hace una peticion para un curso en concreto
        if ( array_filter($arrayRutas)[1] == 'cursos' && is_numeric(array_filter($arrayRutas)[2])) {
            $json = array(
                'detalle' => 'Desde solo un curso'
            );

            echo json_encode($json, true);
        }
    }
}
