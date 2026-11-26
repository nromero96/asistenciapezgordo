<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class UsuariosModel extends CI_Model{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

    public function cantidadUsuarios(){
        $this->db->from('usuarios');
        $this->db->where('estado !=','0');
        return $this->db->count_all_results();
    }

    public function showAllUsuarios(){
		$this->db->select('u.idusuario, u.nombreapellido, u.email, u.telefono, r.nombre as nombrerol, u.estado, u.bfverificado');
    	$this->db->from('usuarios u');
		$this->db->join('roles r', 'u.idrol = r.idrol');
		$this->db->where('u.estado !=','0');
		$query = $this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	public function addUsuario(){
		$password = $this->input->post('password');
		if (!is_string($password)) {
			return false;
		}

		$field = array(
			'nombreapellido' =>$this->input->post('nombreyapellido'),
			'email' =>$this->input->post('email'),
			'telefono' =>$this->input->post('numero'),
			'idrol' =>$this->input->post('rolusuario'),
			'password' => sha1($password)
		);

		$this->db->insert('usuarios',$field);
		if ($this->db->affected_rows() > 0) {
			return true;
		}else{
			return false;
		}
	}
    
    public function getUsuarioEdit(){
		$idu = $this->input->get('idu');
		$this->db->where('idusuario', $idu);
		$query = $this->db->get('usuarios');
		if($query->num_rows() > 0){
			return $query->row();
		}else{
			return false;
		}
	}
	
	public function updateUsuario(){
		$idu = $this->input->post('idusuario');
		$password = $this->input->post('password');
		if ($password !== null && !is_string($password)) {
			return false;
		}
		$field = array(
			'nombreapellido' =>$this->input->post('nombreyapellido'),
			'telefono' =>$this->input->post('numero'),
			'idrol' =>$this->input->post('rolusuario')
		);

		if ($password !== null && $password !== '') {
			$field['password'] = sha1($password);
		}

		$this->db->where('idusuario',$idu);
		$this->db->update('usuarios',$field);
		if($this->db->affected_rows() > 0){
			return true;
		}else{
			return false;
		}
	}


	public function updatePerfil($idu){
		$password = $this->input->post('password');
		if ($password !== null && !is_string($password)) {
			return false;
		}
		$field = array(
			'nombreapellido' =>$this->input->post('nombreyapellido'),
			'telefono' =>$this->input->post('numero')
		);

		if ($password !== null && $password !== '') {
			$field['password'] = sha1($password);
		}

		$this->db->where('idusuario',$idu);
		$this->db->update('usuarios',$field);
		if($this->db->affected_rows() > 0){
			return true;
		}else{
			return false;
		}
	}
	
	public function deleteUsuario(){
		$idp = $this->input->get('idu');
		$field = array(
			'estado' => "0",
		);
		$this->db->where('idusuario', $idp);
		$this->db->update('usuarios',$field);
		if($this->db->affected_rows() > 0){
			return true;
		}else{
			return false;
		}
	}


	public function updateEstadoUsuario(){
		$idp = $this->input->get('idu');
        $valchbx = $this->input->get('valchbx');

		if($valchbx == '99'){
			$field = array( 'estado' => "1", );
		}else{
			$field = array( 'estado' => "99", );
		}

		$this->db->where('idusuario', $idp);
		$this->db->update('usuarios',$field);
		if($this->db->affected_rows() > 0){
			return true;
		}else{
			return false;
		}
	}



	public function showHistorialLogin(){
		$this->db->select('u.nombreapellido, u.email, h.ip, h.fechahora');
    	$this->db->from('historial_login h');
		$this->db->join('usuarios u', 'h.idusuario = u.idusuario');
		$this->db->order_by('h.idhl', 'DESC');
		$query = $this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	public function showCantidadLogin(){
		
		$query= $this->db->query('SELECT u.idusuario, u.nombreapellido, u.email, count(*) AS cantidadlogin FROM historial_login h INNER JOIN usuarios u ON h.idusuario = u.idusuario GROUP BY h.idusuario');
		if($query->num_rows() > 0){
		 	return $query->result();
		 }else{
			return false;
	 	}

	}


	

}
