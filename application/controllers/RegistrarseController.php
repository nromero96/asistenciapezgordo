<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class RegistrarseController extends CI_Controller {

    public function __construct()
	{
		parent::__construct();
		$this->load->Model('RegistrarseModel');
	}

	public function index(){
		$this->load->view('registrarse');
	}
    
	public function addRegister(){
        $result = $this->RegistrarseModel->addRegister();
		if($result == false){
			echo 'Ocurrio un erro inesperado.';
		} else {
			redirect('/questions/'.$result.'', 'refresh');
		}
	}
	

}
