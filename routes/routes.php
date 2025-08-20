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
            if (  $_SERVER['REQUEST_METHOD'] && $_SERVER['REQUEST_METHOD'] == 'POST' ) {
                $datos = array(
                    'primer_nombre' => $_POST['primer_nombre'],
                    'primer_apellido' => $_POST['primer_apellido'],
                    'email' => $_POST['email']
                );


                $createClient = new ClientController();
                $createClient->cretaeClient($datos);
            }

            return;
        }

        // Cuando se realiza una peticion a la API cursos
        if ( array_filter($arrayRutas)[1] == 'cursos' ) {
            // peticiones de tipo get
            if ( isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'GET' ) {
                $getCourses = new CourseController();
                $getCourses->getAllCourses();
            }   
            // peticiones de tipo post
            if ( isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'POST' ) {
                $createCourse = new CourseController();
                $createCourse->createCourse();
            }
            
            return;
        } 
    } else {
        // cuando solo se hace una peticion para un curso en concreto
        if ( array_filter($arrayRutas)[1] == 'cursos' && is_numeric(array_filter($arrayRutas)[2])) {
            if ( isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'PUT' ) {
                $updateCourse = new CourseController();
                $updateCourse->updateCourse(array_filter($arrayRutas)[2]);
            }   

            if ( isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'GET' ) {
                $getCourse = new CourseController();
                $getCourse->getCourse(array_filter($arrayRutas)[2]);
            }

            if ( isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'DELETE' ) {
                $deleteCourse = new CourseController();
                $deleteCourse->deleteCourse(array_filter($arrayRutas)[2]);
            }
        }
    }
}
