<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class RegistrarseModel extends CI_Model{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function addRegister(){
		$field = array(
			'nombresyapellidos' =>$this->input->post('nombresyapellidos'),
			'correo' =>$this->input->post('correo'),
			'autoriza' =>$this->input->post('autorizacion')
		);

		$this->db->insert('trivia1',$field);
		if ($this->db->affected_rows() > 0) {
			$insertId = $this->db->insert_id();
			return  $insertId;
		}else{
			return false;
		}
	}

    
}