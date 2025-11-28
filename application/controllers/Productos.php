<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Productos extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Solo cargar modelos necesarios
        $this->load->model('Productos_model');
        $this->load->model('Menu_model');
    }

    // Página principal de productos
    public function index() {
        $data = [];

        // Variables básicas
        $data['titulo_pagina'] = 'Productos | La Anita';
        $data['menu_items']   = $this->Menu_model->obtener_items_nav() ?? [];
        $data['productos']    = $this->Productos_model->get_productos() ?? [];

        // Cargar vistas
        $this->load->view('templates/header_view', $data);
        $this->load->view('la_anita/productos_view', $data);
        $this->load->view('templates/footer_view');
    }

    // Detalle de producto
    public function detalle($id) {
        $data = [];

        $data['menu_items']   = $this->Menu_model->obtener_items_nav() ?? [];
        $data['producto']     = $this->Productos_model->get_producto_detalle($id);

        if (!$data['producto']) {
            show_404();
        }

        $data['titulo_pagina'] = $data['producto']->nombre;
        $data['productos_relacionados'] = 
            $this->Productos_model->get_productos_relacionados($id) ?? [];

        // Cargar vistas
        $this->load->view('templates/header_view', $data);
        $this->load->view('la_anita/producto_detalle_view', $data);
        $this->load->view('templates/footer_view');
    }

}
