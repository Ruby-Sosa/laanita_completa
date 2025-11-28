<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @property CI_Loader $load
 * @property PM $PM
 */
class Productos extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Productos_model', 'PM');
    }

    public function index()
    {
        $data['titulo_pagina'] = 'Productos | La Anita';
        $data['productos'] = $this->PM->get_productos();

        $this->load->view('admin/header_view', $data);
        $this->load->view('admin/sidebar');
        $this->load->view('admin/productos_view', $data);
        $this->load->view('admin/footer_view');
    }

    public function recargar()
    {
        echo json_encode($this->PM->get_productos());
    }

    public function agregar()
    {
            $data = [
            'nombre'        => $this->input->post('nombre'),
            'descripcion'   => $this->input->post('descripcion'),
            'precio'        => $this->input->post('precio'),
            'categoria'     => $this->input->post('categoria'),
            'es_lanzamiento'=> $this->input->post('es_lanzamiento'),
            'status'        => $this->input->post('status'),
            'imagen_url'    => $this->input->post('imagen_url') // ← AQUI SE GUARDA LA URL
        ];

        $this->PM->agregarProducto($data);
        redirect('admin/productos');
    }

    public function modificar()
    {
        $id = $this->input->post('id');

        $data = [
            'nombre'        => $this->input->post('nombre'),
            'descripcion'   => $this->input->post('descripcion'),
            'precio'        => $this->input->post('precio'),
            'categoria'     => $this->input->post('categoria'),
            'es_lanzamiento'=> $this->input->post('es_lanzamiento'),
            'status'        => $this->input->post('status'),
            'imagen_url'    => $this->input->post('imagen_url')
        ];


        $this->PM->modificarProducto($id, $data);
        redirect('admin/productos');
    }

    public function eliminar($id)
    {
        $this->PM->eliminarProducto($id);
        echo "OK";
    }
}
