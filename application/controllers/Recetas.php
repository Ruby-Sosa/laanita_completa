<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Recetas extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Solo cargar lo necesario
        $this->load->model('Recetas_model');  
        $this->load->model('Menu_model');
    }

    // ============================
    //      LISTADO DE RECETAS
    public function index() {

        $data['titulo_pagina'] = 'Recetas / Blogs | La Anita';
        $data['menu_items'] = $this->Menu_model->obtener_items_nav();
        $data['recetas'] = $this->Recetas_model->get_recetas();

        // Cargar vistas
        $this->load->view('templates/header_view', $data);
        $this->load->view('la_anita/recetas_view', $data);
        $this->load->view('templates/footer_view');
    }

    // ============================
    //      DETALLE DE RECETA
    public function detalle($id) {

        $receta = $this->Recetas_model->get_receta($id);

        // Si no existe, mostrar 404
        if (!$receta) {
            show_404();
            return;
        }

        $data['titulo_pagina'] = $receta->titulo . " | La Anita";
        $data['receta'] = $receta;
        $data['menu_items'] = $this->Menu_model->obtener_items_nav();

        // Cargar vistas
        $this->load->view('templates/header_view', $data);
        $this->load->view('la_anita/receta_detalle_view', $data);
        $this->load->view('templates/footer_view');
    }
}
