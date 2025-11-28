<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 * @property CI_Loader $load
 * @property Admin_model $Admin_model
 * @property Secciones_model $Secciones_model
 * @property input $input
 * @property Productos_model $Productos_model
 */
class Admin extends CI_Controller {
    public function __construct()
    {


        parent::__construct();
        // Cargar los modelos necesarios
        $this->load->model('admin/Admin_model', 'Admin_model');
        $this->load->model('admin/Secciones_model', 'Secciones_model');
        $this->load->model('admin/Productos_model', 'Productos_model');
    }

    // Página principal del panel
    public function index()
    {
        $this->load->view('admin/header_view');
        $this->load->view('admin/sidebar');
        $this->load->view('admin/dashboard_view');
        $this->load->view('admin/footer_view');
    }
    // Módulo de secciones
    public function secciones()
    {
       $data['secciones'] = $this->Secciones_model->obtener_activas();
        $this->load->view('admin/headerview');
        $this->load->view('admin/sidebar');
        $this->load->view('admin/secciones_view', $data);
        $this->load->view('admin/footer_view');
    }
    // Módulo de productos
    public function productos()
    {
      $data['productos'] = $this->Productos_model->get_productos();
        $this->load->view('admin/header_view');
        $this->load->view('admin/sidebar');
        $this->load->view('admin/productos_view', $data);
        $this->load->view('admin/footer_view');
    }
    public function buscar()
{
    $query = $this->input->get('q');

    // Cargar modelos existentes
    $this->load->model('admin/Admin_model');
    $this->load->model('admin/Productos_model');
    $this->load->model('admin/Secciones_model');
}

}
