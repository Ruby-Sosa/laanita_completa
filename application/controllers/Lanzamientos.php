<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Loader $load
 * @property Productos_model $Productos_model
 */

class Lanzamientos extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Productos_model');
        $this->load->library('session');

    }

    /**
     * Mostrar la lista de lanzamientos
     */
    public function index() 
    {
        $data['titulo_pagina'] = "Lanzamientos | La Anita";
       
        if ($this->session->userdata('logueado')) {
            $usuario_id = $this->session->userdata('usuario_id');
            $carrito = $this->Carrito_model->obtener_carrito_usuario($usuario_id);
            if (!empty($carrito)) {
                $data['carrito'] = $carrito;
            }
        }

        // 🔥 Aquí estaba el error: antes era $data['productos']
        $data['lanzamientos'] = $this->Productos_model->get_lanzamientos();

        // Cargar menú
        $data['menu_items'] = [
            (object) ['titulo' => 'La Anita', 'url' => ''],
            (object) ['titulo' => 'Nosotros', 'url' => 'nosotros'],
            (object) ['titulo' => 'Productos', 'url' => 'productos'],
            (object) ['titulo' => 'Lanzamientos', 'url' => 'lanzamientos'],
            (object) ['titulo' => 'Recetas / Blogs', 'url' => 'recetas'],
            (object) ['titulo' => 'Contacto', 'url' => 'contacto']
        ];

        $this->load->view('templates/header_view', $data);
        $this->load->view('la_anita/lanzamientos_view', $data);
        $this->load->view('templates/footer_view');
    }

    /**
     * Mostrar el detalle de un producto
     */
    public function detalle($id)
    {
        $data['producto'] = $this->Productos_model->get_producto_detalle($id);

        if (!$data['producto']) {
            show_404();
        }

        $data['titulo_pagina'] = $data['producto']->nombre;
        $data['relacionados'] = $this->Productos_model->get_productos_relacionados($id);

        $data['menu_items'] = [
            (object) ['titulo' => 'La Anita', 'url' => ''],
            (object) ['titulo' => 'Nosotros', 'url' => 'nosotros'],
            (object) ['titulo' => 'Productos', 'url' => 'productos'],
            (object) ['titulo' => 'Lanzamientos', 'url' => 'lanzamientos'],
            (object) ['titulo' => 'Recetas / Blogs', 'url' => 'recetas'],
            (object) ['titulo' => 'Contacto', 'url' => 'contacto']
        ];

        $this->load->view('templates/header_view', $data);
        $this->load->view('la_anita/lanzamiento_detalle_view', $data);
        $this->load->view('templates/footer_view');
    }
}

