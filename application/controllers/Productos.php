<?php
defined('BASEPATH') or exit('No acceso al codigo');
/**
 * @property Producto_model $Producto_model
 */
class Productos extends CI_Controller{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Producto_model');
        $this->load->library('form_validation');
    }

    //read leer
    public function index()
    {
        $data['productos'] = $this->Producto_model->get_all();
        $this->load->view('/productos/index',$data);
    }
    //crear
    public function crear(){
        $this->load->view('productos/form');
    }
    
    public function guardar(){
        $this->form_validation->set_rules('nombre','Nombre','required');
        if($this->form_validation->run() ==FALSE){
            $this->load->view('/productos/form');
        }else{
            $data=[
            'nombre'=>$this->input->post('nombre'),
            'precio'=>$this->input->post('precio')
            ];
            $this->Producto_model->crear($data);
            redirect('productos'); 
        }
    }

    //update
    public function editar($id){
        $data['producto']=$this->Producto_model->get_byid($id);
        $this->load->view('productos/form',$data);
    }

    public function actualizar($id){
        $this->form_validation->set_rules('nombre','Nombre','required');
        if($this->form_validation->run() ==FALSE){
            $data['producto']
        }else{

        }
    }
}
?>