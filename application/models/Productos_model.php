<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Productos_model extends CI_Model {

    /**
     * Obtener todos los productos
     */
    public function get_productos() {
        return $this->db->get('productos')->result();
    }

    /**
     * Obtener solo los lanzamientos
     */
    public function get_lanzamientos() {
        return $this->db->where('es_lanzamiento', 1)
                        ->get('productos')
                        ->result();
    }

    /**
     * Obtener lanzamientos aleatorios
     */
    public function get_random_lanzamientos($limit = 6) {
        $sql = "SELECT TOP $limit * 
                FROM productos 
                WHERE es_lanzamiento = 1 
                ORDER BY NEWID()";

        return $this->db->query($sql)->result();
    }

    /**
     * Obtener detalle completo del producto
     */
    public function get_producto_detalle($id) {
        return $this->db->where('id', $id)
                        ->get('productos')
                        ->row();
    }

    /**
     * Obtener productos relacionados por categoría
     * (Este método queda opcional si lo quieres usar después)
     */
    public function get_relacionados($categoria, $id_actual)
    {
        return $this->db->where('categoria', $categoria)
                        ->where('id !=', $id_actual)
                        ->where('status', 1)
                        ->limit(3)
                        ->get('productos')
                        ->result();
    }

    /**
     * Obtener 3 productos relacionados aleatorios
     * (El que sí estamos usando)
     */
    public function get_productos_relacionados($id_actual)
    {
        $sql = "SELECT TOP 3 *
                FROM productos
                WHERE id != ?
                ORDER BY NEWID()";

        return $this->db->query($sql, array($id_actual))->result();
    }
    /**
 * Obtener producto por id (alias de get_producto_detalle)
 */
    public function getById($id) {
    return $this->db->where('id', $id)->get('productos')->row_array();
}


}
