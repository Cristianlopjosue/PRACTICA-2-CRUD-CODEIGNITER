<?php
defined('BASEPATH') or exit('No acceso al codigo');
class Vehiculos extends CI_Controller{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Vehiculos_model');
        $this->load->library('form_validation');
        $this->load->helper('form');
    }

    //read leer
    public function index()
    {
        $data['Vehiculos'] = $this->Vehiculos_model->get_all();
        $this->load->view('/Vehiculos/index',$data);
    }
    //crear
    public function crear(){
        $this->load->view('Vehiculos/form');
    }
    
    public function guardar(){
        $this->form_validation->set_rules('marca','Marca','required');
        if($this->form_validation->run() ==FALSE){
            $this->load->view('/Vehiculos/form');
        }else{
            $data = [
                'marca' => $this->input->post('marca'),
                'modelo' => $this->input->post('modelo'),
                'placa' => $this->input->post('placa'),
                'anio_fabricacion' => $this->input->post('anio_fabricacion')
            ];
            $this->Vehiculos_model->crear($data);
            redirect('Vehiculos'); 
        }
    }

    //update
    public function editar($id){
        $data['Vehiculos']=$this->Vehiculos_model->get_byid($id);
        $this->load->view('Vehiculos/form',$data);
    }
    // ACTUALIZAR
    public function actualizar($id)
    {
        $this->form_validation->set_rules('marca','Marca','required');
        if($this->form_validation->run() == FALSE){
            $data['Vehiculos'] = $this->Vehiculos_model->get_byid($id);
            $this->load->view('Vehiculos/form', $data);
        }else{
            $data = [
                'marca' => $this->input->post('marca'),
                'modelo' => $this->input->post('modelo'),
                'placa' => $this->input->post('placa'),
                'anio_fabricacion' => $this->input->post('anio_fabricacion')
            ];
            $this->Vehiculos_model->actualizar($id, $data);
            redirect('Vehiculos');
        }
    }

    // ELIMINAR
    public function eliminar($id)
    {
        $this->Vehiculos_model->eliminar($id);
        redirect('Vehiculos');
    }
}
?>