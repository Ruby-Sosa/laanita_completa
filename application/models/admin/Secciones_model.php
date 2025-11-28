<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Secciones_model extends CI_Model {

    private $tabla = 'cat_contenido';

    public function obtener_activas() {
        return $this->db->get($this->tabla)->result();
    }

    public function updateSeccion($id, $data) {
        return $this->db->where('id', $id)->update($this->tabla, $data);
    }

    public function deleteSeccion($id) {
        return $this->db->where('id', $id)->delete($this->tabla);
    }


public function insertarSeccion($data) {
    return $this->db->insert($this->tabla, $data);
}

    public function agregar()
{
    $data = [
        'nombre_seccion' => $this->input->post('nombre_seccion'),
        'slug' => $this->input->post('slug'),
        'estatus' => $this->input->post('estatus'),
        'contenido' => null
    ];

    $this->Secciones_model->insertSeccion($data);
    redirect('admin/secciones');
}

    public function modificar()
    {
        $id = $this->input->post('id');

        if (!$id) {
            show_error("ID no válido");
        }

        $data = [
            'nombre_seccion' => $this->input->post('nombre_seccion'),
            'slug' => $this->input->post('slug'),
            'estatus' => $this->input->post('estatus'),
        ];

        $this->Secciones_model->updateSeccion($id, $data);

        redirect('admin/secciones');
    }

        public function insertSeccion($data)
    {
        return $this->db->insert('cat_contenido', $data);
    }
}

