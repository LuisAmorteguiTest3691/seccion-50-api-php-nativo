<?php

class ClientController {
    public function cretaeClient($datos) {
        // validar nombre
        if ( isset($datos["nombre"]) && !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $datos["nombre"]) ) {
            $json = array(
                'status' => 404,
                'detalle' => 'Solo se permiten letras para el primer nombre del usuario' 
            );

            echo json_encode($json, true);

            return;
        }
        //validar apellido
        if ( isset($datos['apellido']) && !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $datos["apellido"]) ) {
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

                return;
            }
        }
        // credenciales de la API
        $idCliente = str_replace("$", "a", crypt($datos['nombre'].$datos['apellido'].$datos['email'], '$2a$07$afartwetsdAD52356FEDGsfhsd$'));
        $llaveSecreta =  str_replace("$", "o", crypt($datos['nombre'].$datos['apellido'].$datos['email'], '$2a$07$afartwetsdAD52356FEDGsfhsd$'));

        $datos['id_cliente'] = $idCliente;
        $datos['llave_secreta'] = $llaveSecreta;
        $datos['created_at'] = date('Y-m-d h:i:s');
        $datos['updated_at'] = date('Y-m-d h:i:s');

        $createClient = ClientModel::createClient('clientes', $datos);        

        if ( $createClient == 'ok' ) {
            $json = array(
                'status' => 200,
                'detalle' => 'Registro exitoso, por favor guardar las credenciales',
                "credenciales" => array(
                    'id_cliente' => $idCliente,
                    'llave_secreta' => $llaveSecreta
                )
            );

            echo json_encode($json, true);
        } else {
            $json = array(
                'status' => 404,
                'detalle' => 'Error a la hora de crear la informacion en las bases de datos',
                'error' => json_encode($createClient, true)
            );
            echo json_encode($json, true);
        }
    }

    public function getClient() {
        
    }
}