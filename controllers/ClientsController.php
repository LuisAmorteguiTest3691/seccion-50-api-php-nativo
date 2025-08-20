<?php

class ClientController {
    public function cretaeClient($datos) {
        // validar nombre
        if ( isset($datos["primer_nombre"]) && !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $datos["primer_nombre"]) ) {
            $json = array(
                'status' => 404,
                'detalle' => 'Solo se permiten letras para el primer nombre del usuario' 
            );

            echo json_encode($json, true);

            return;
        }
        //validar apellido
        if ( isset($datos['primer_apellido']) && !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $datos["primer_apellido"]) ) {
            $json = array(
                'status' => 404,
                'detalle' => 'Solo se permiten letras para el primer apellido del usuario'
            );

            echo json_encode($json, true);

            return;
        }
        //validar email
        if ( isset($datos['email']) && !preg_match('/^[^0-9][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[@][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,4}$/', $datos['email']) ) {
            $json = array(
                'status' => 404,
                'detalle' => 'El corre no es valido'
            );

            echo json_encode($json, true);

            return;
        }
        // validar si el email existe
        $clientes = ClientModel::getClients('clientes', $id = null);

        foreach ( $clientes as $cliente ) {
            if  ( $cliente['email'] == $datos['email'] ) {
                $json = array(
                    'status' => 404,
                    'detalle' => 'El correo ya existe'
                );
                
                echo json_encode($json, true);
            }
        }
    }

    public function getClient() {
        
    }
}