<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Recetas_model extends CI_Model {

    // ====================================
    //   OBTENER TODAS LAS RECETAS
    // ====================================
    public function get_recetas() {
        $query = $this->db->get('recetas');  // nombre de tu tabla en SQL Server
        return $query->result();
    }

    // ====================================
    //   OBTENER RECETA POR ID
    // ====================================
    public function get_receta($id) {
        return $this->db
                    ->where('id', $id)
                    ->get('recetas')
                    ->row();
    }
}
