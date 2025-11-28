<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Secciones del panel de administración
 * 
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property Secciones_model $Secciones_model
 * @property CI_DB_query_builder $db
 */
class Secciones extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Cargar el modelo como alias correcto
        $this->load->model('admin/Secciones_model', 'Secciones_model');
    }

    /**
     * Vista principal de listado de secciones
     */
    public function index() {

        $data['secciones'] = $this->Secciones_model->obtener_activas();

        $this->load->view('admin/header_view');
        $this->load->view('admin/sidebar');
        $this->load->view('admin/secciones_listar', $data);
        $this->load->view('admin/footer_view');
    }

    /**
     * Insertar nueva sección (AJAX)
     */
    public function agregar() {

        $data = [
            'nombre_seccion' => $this->input->post('nombre_seccion'),
            'slug' => $this->input->post('slug'),
            'estatus' => $this->input->post('estatus'),
            'contenido' => NULL   // Puedes cambiar esto si luego usas contenido
        ];

        $this->Secciones_model->insertSeccion($data);

        echo json_encode(['status' => 'ok']);
    }

    /**
     * Modificar sección (AJAX)
     */
    public function modificar() {

        $id = $this->input->post('id');

        $data = [
            'nombre_seccion' => $this->input->post('nombre_seccion'),
            'slug' => $this->input->post('slug'),
            'estatus' => $this->input->post('estatus'),
        ];

        $this->Secciones_model->updateSeccion($id, $data);

        echo json_encode(['status' => 'ok']);
    }

    /**
     * Eliminar sección (AJAX)
     */
    public function eliminar($id) {

        $this->Secciones_model->deleteSeccion($id);

        echo json_encode(['status' => 'ok']);
    }

    /**
     * Recargar tabla (AJAX)
     */
    public function recargar() {

        echo json_encode($this->Secciones_model->obtener_activas());
    }
}

