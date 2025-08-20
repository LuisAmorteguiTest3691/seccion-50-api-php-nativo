<?php

require_once 'conexion.php';

class CoursesModel {
    static public function getAllCourses() {
        $stmt = Conectar::conectar()->prepare("SELECT * FROM cursos");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_CLASS);
        return $data;

        $stmt = null;
    } 
}