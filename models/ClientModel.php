<?php

require_once 'conexion.php';

class ClientModel {
    static public function createClient($table, $data) {

    }

    static public function getClients($table, $id) {
        if ( $id == null ) {
            $link = Conectar::conectar()->prepare("SELECT * FROM $table");
            $link->execute();
            return $link->fetchAll();
            $link = null;
        } else {
            
        }
    }
}