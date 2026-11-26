<?php



defined('BASEPATH') OR exit('No direct script access allowed');



class RegistroModel extends CI_Model{



	public function __construct()

	{

		parent::__construct();

		$this->load->database();

	}



    public function cantidadUsuarios(){

        $this->db->from('registro_numero');

        $this->db->where('estado !=','0');

        return $this->db->count_all_results();

    }



    public function showAllRegistro(){

		$this->db->select('*');

    	$this->db->from('trivia1');

    	$this->db->order_by('id','desc');

    	$this->db->limit(20);

		$query = $this->db->get();

		if($query->num_rows() > 0){

			return $query->result();

		}else{

			return false;

		}

	}

	

	

	public function buscarregistro($numero){

        $this->db->where("placa",$numero);

        $result = $this->db->get("trivia1");

        if($result->num_rows()>0){

            return $result->row();

        }else{

            return false;

        }

    }

	



	// public function addNumero(){

	// 	$field = array(

	// 		'numero' =>$this->input->post('numero'),

	// 		'estado' =>$this->input->post('estado')

	// 	);



	// 	$this->db->insert('registro_numero',$field);

	// 	if ($this->db->affected_rows() > 0) {

	// 		return true;

	// 	}else{

	// 		return false;

	// 	}

	// }

    

    // public function getRegistroEdit(){

	// 	$idr = $this->input->get('idr');

	// 	$this->db->where('id', $idr);

	// 	$query = $this->db->get('registro_numero');

	// 	if($query->num_rows() > 0){

	// 		return $query->row();

	// 	}else{

	// 		return false;

	// 	}

	// }

	

	// public function updateNumero(){

	// 	$idn = $this->input->post('idnumero');

	// 	$field = array(

	// 		'numero' =>$this->input->post('numero'),

	// 		'estado' =>$this->input->post('estado')

	// 	);



	// 	$this->db->where('id',$idn);

	// 	$this->db->update('registro_numero',$field);

	// 	if($this->db->affected_rows() > 0){

	// 		return true;

	// 	}else{

	// 		return false;

	// 	}

	// }



}