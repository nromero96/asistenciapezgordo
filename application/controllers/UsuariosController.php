<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UsuariosController extends CI_Controller {

    public function __construct()
	{
		parent::__construct();
		$this->load->Model('UsuariosModel');
	}

	public function index(){

		if($this->session->userdata('user') && $this->session->userdata('idrol') =='1'){
			$this->load->view('pages/usuarios');
        }else{
			redirect(base_url(), 'refresh');
        }
	}
    
    public function showAllUsuarios(){
		$result = $this->UsuariosModel->showAllUsuarios();
		echo json_encode($result);
	}

	public function addUsuario(){
		$result = $this->UsuariosModel->addUsuario();
		echo json_encode($result);
	}
    
    public function getUsuarioEdit(){
		$result = $this->UsuariosModel->getUsuarioEdit();
		echo json_encode($result);
	}
	
	public function updateUsuario(){
		$result = $this->UsuariosModel->updateUsuario();
		echo json_encode($result);
	}

	public function updatePerfil(){
		$idu = $this->session->userdata('idusuario');
		$result = $this->UsuariosModel->updatePerfil($idu);
		echo json_encode($result);
	}
	
	public function deleteUsuario(){
		$result = $this->UsuariosModel->deleteUsuario();
		$msg['success'] = false;
		$msg['type'] = 'deleted';
		if($result){
			$msg['success']=true;
		}
		echo json_encode($msg);
	}

	public function updateEstadoUsuario(){
		$result = $this->UsuariosModel->updateEstadoUsuario();
		echo json_encode($result);
	}

	public function vistaHistorialLogin(){
		if($this->session->userdata('user') && $this->session->userdata('idrol') =='1'){
			$this->load->view('pages/historial-login');
        }else{
			redirect(base_url(), 'refresh');
        }
	}
	
	public function showHistorialLogin(){
		$result = $this->UsuariosModel->showHistorialLogin();
		echo json_encode($result);
	}
	
	public function showCantidadLogin(){
		$result = $this->UsuariosModel->showCantidadLogin();
		echo json_encode($result);
    }


}
