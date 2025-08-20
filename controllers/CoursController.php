<?php

class CourseController {
    public function createCourse() {
        $json = array(
            'detalle' => 'Curso creado'
        );

        echo json_encode($json, true);
    }

    public function getAllCourses() {
        $coursesAll = CoursesModel::getAllCourses('cursos');
        
        $json = array(
            'status' => 200,
            'total registros' => count($coursesAll),
            'detalle' =>  $coursesAll
        );

        echo json_encode($json, true);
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