<?php

class ClientController {
    public function cretaeClient() {
        $json = array(
            'detalle' => 'Cliente creado'
        );

        echo json_encode($json, true);
    }

    public function getClient() {
        
    }
}