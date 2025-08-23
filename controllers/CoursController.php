<?php

class CourseController {
    public function createCourse() {
        $json = array(
            'detalle' => 'Curso creado'
        );

        echo json_encode($json, true);
    }

    public function getAllCourses() {
        // clientes existentes en nuestra nase de datos
        $clientes = ClientModel::getClients('clientes', $id = null);
        if ( isset($_SERVER['PHP_AUTH_USER']) && isset($_SERVER['PHP_AUTH_PW']) ) {
            foreach ( $clientes as $cliente ) {
                if ( "Basic " . base64_encode($_SERVER['PHP_AUTH_USER'] . ":" . $_SERVER['PHP_AUTH_PW']) ==
                     "Basic " . base64_encode($cliente['id_cliente'] . ":" . $cliente['llave_secreta']) ) {
                    // llamamos todos los cursos
                    $getAllCourses = ClientModel::getClients('cursos', $id = null);

                    if ( !empty($getAllCourses) ) {
                        $json = array(
                            'status' => 200,
                            'total registros' => count($getAllCourses),
                            'detalle' => $getAllCourses
                        );
                        echo json_encode($json, true);
                        return;
                    } else {
                        $json = array(
                            'estatus' => 200,
                            'total registros' => count($getAllCourses),
                            'detalle' =>'No existen registros'
                        );
                        echo json_encode($json, true);

                        return;
                    }
                } else {
                    $json = array(
                        'status' => 404,
                        'detalle' => 'El token no es valido'
                    );
                }
            }   
        } else {
            $json = array(
                'status' => 404,
                'detalle' => 'No esta autorizado para recibir los registros'
            );
        }

        echo json_encode($json, true);	

		return;  
    }

    public function updateCourse($id) {
        $json = array(
            'detalle' => 'Curso creado ' . $id
        );

        echo json_encode($json, true);
    }

    public function getCourse($id) {
        $json = array(
            'detalle' => 'El curso consultado es ' . $id
        );

        echo json_encode($json, true);
    }

    public function deleteCourse($id) {
        $json = array(
            'detalle' => 'El curos eliminado es ' .$id
        );

        echo json_encode($json, true);
    }
}