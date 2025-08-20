<?php

require_once 'conexion.php';

class ClientModel {
    static public function createClient($table, $data) {
        $stmt = Conectar::conectar()->prepare("INSERT INTO $table(nombre, apellido, email, id_cliente, llave_secreta, created_at, updated_at) VALUES (:nombre, :apellido, :email, :id_cliente, :llave_secreta, :created_at, :updated_at)");
        $stmt->bindParam(":nombre", $data['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(":apellido", $data['apellido'], PDO::PARAM_STR);
        $stmt->bindParam(":email", $data['email'], PDO::PARAM_STR);
        $stmt->bindParam(":id_cliente", $data['id_cliente'], PDO::PARAM_STR);
        $stmt->bindParam(":llave_secreta", $data['llave_secreta'], PDO::PARAM_STR);
        $stmt->bindParam(":created_at", $data['created_at'], PDO::PARAM_STR);
        $stmt->bindParam(":updated_at", $data['updated_at'], PDO::PARAM_STR);

        if ( $stmt->execute() ) {
            return 'ok';
        } else {
            die('Error al crear el usuario');
        }

        $stmt = null;
        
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