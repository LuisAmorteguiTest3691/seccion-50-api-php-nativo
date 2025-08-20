<?php

class Conectar {
    static public function conectar() {
        try {
            $link = new PDO("mysql:host=localhost;dbname=apirest", "root", "");
            $link->exec("set names utf8");
            return $link;
        } catch (PDOException $e) {
            die('Error al conectar con la base de datos ' . $e);
        }
    }
}