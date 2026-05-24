<?php
defined('BASEPATH') or exit('No acceso al codigo');

class Producto_model extends CI_Model{

    private $tabla = 'productos';

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all()
    {
        return $this->db->get($this->tabla)->result_array();
    }

    public function get_byid($id)
    {
        return $this->db
            ->where('id',$id)
            ->get($this->tabla)
            ->row_array();
    }

    public function crear($data)
    {
        return $this->db->insert($this->tabla,$data);
    }

    public function actualizar($id,$data)
    {
        $this->db->where('id',$id);

        return $this->db->update($this->tabla,$data);
    }

    public function eliminar($id)
    {
        $this->db->where('id',$id);

        return $this->db->delete($this->tabla);
    }
}
?>