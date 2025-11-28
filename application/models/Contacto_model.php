<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contacto_model extends CI_Model {

    public function guardar_mensaje($data) {
        $data['fecha'] = date('Y-m-d H:i:s'); // agrega fecha actual
        return $this->db->insert('mensajes_contacto', $data);
    }
}
