<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Productos_model extends CI_Model {

    public function __construct()
    {
        parent::__construct(); // Inicializa correctamente el modelo
    }

    /**
     * Obtiene todos los productos
     * 
     * @return array Lista de productos
     */
    public function get_productos()
    {
        // SELECT * FROM productos
        $query = $this->db->get('productos');
        return $query->result();
    }

    /**
     * Obtiene productos marcados como "lanzamientos" de forma aleatoria
     * 
     * @return array Lista de productos lanzamientos aleatorios
     */
    public function get_random_lanzamientos()
    {
        // Filtra los que tienen es_lanzamiento = 1
        $this->db->where('es_lanzamiento', 1);

        // Orden aleatorio y máximo 6
        $this->db->order_by('NEWID()');
        $this->db->limit(6);

        $query = $this->db->get('productos');
        return $query->result();
    }
    
    // Agregar producto
    public function agregarProducto($data) {
        return $this->db->insert('productos', $data);
    }

    // Obtener producto por ID
    public function getProductoById($id) {
        return $this->db->get_where('productos', ['id' => $id])->row();
    }

    // Modificar producto
    public function modificarProducto($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('productos', $data);
    }

    // Eliminar producto
    public function eliminarProducto($id) {
        return $this->db->delete('productos', ['id' => $id]);
    }

    public function productos_recargar() {
        $this->load->model('Productos_model');
        echo json_encode($this->Productos_model->get_productos());
    }
}
