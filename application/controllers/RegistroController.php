<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class RegistroController extends CI_Controller {

    public function __construct()
	{

		parent::__construct();
		$this->load->Model('RegistroModel');

	}



	public function index(){
		if($this->session->userdata('user') && $this->session->userdata('idrol') =='1'){
			$this->load->view('pages/registro');
        }else{
			redirect(base_url(), 'refresh');
        }

	}

    

    public function showAllRegistro(){

		$result = $this->RegistroModel->showAllRegistro();

		echo json_encode($result);

	}

	

	public function buscarregistro(){
		$output = array('error' => false);
        $numero = $this->input->post("searchnumero");
		$resp = $this->RegistroModel->buscarregistro($numero);
		if($resp){
			$output = $resp;
		}

		else{

			$output['error'] = true;
			$output['message'] = 'La placa ingresado no se encuetra registrado.';

		}

 		echo json_encode($output); 

	}



	// public function addNumero(){

	// 	$result = $this->RegistroModel->addNumero();

	// 	echo json_encode($result);

	// }

    

    // public function getRegistroEdit(){

	// 	$result = $this->RegistroModel->getRegistroEdit();

	// 	echo json_encode($result);

	// }

	

	// public function updateNumero(){

	// 	$result = $this->RegistroModel->updateNumero();

	// 	echo json_encode($result);

	// }

	

}

