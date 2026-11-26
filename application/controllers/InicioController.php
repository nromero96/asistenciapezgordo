<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class InicioController extends CI_Controller {

	public function index()
	{
		if($this->session->userdata('user')){
			$this->load->view('pages/inicio');
        }else{
			redirect(base_url('login'), 'refresh');
        }
	}
}
