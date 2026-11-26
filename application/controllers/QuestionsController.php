<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class QuestionsController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
            $this->load->library('session');
		$this->load->model("QuestionsModel");
	}

	public function index(){
		
	}

    public function viewquestions($slug){
        $data['detailinsc'] = $this->QuestionsModel->viewdataregiter($slug);
        $data['preguntas'] = $this->QuestionsModel->viewquestionsregiter();
        $data['respuestas'] = $this->QuestionsModel->viewrespuestaslist();
        $this->load->view('questions.php',$data);
    }

	public function validarespuestas(){

		$idregtrivia = $this->input->post('idregtrivia');

		$idpregunta1 = $this->input->post('pregunta1');
		$idpregunta2 = $this->input->post('pregunta2');
		$idpregunta3 = $this->input->post('pregunta3');
		$idpregunta4 = $this->input->post('pregunta4');
		$idpregunta5 = $this->input->post('pregunta5');


		$result = $this->QuestionsModel->validarespuestas($idpregunta1,$idpregunta2,$idpregunta3,$idpregunta4,$idpregunta5);

		if($result->respuesta1=='si' && $result->respuesta2=='si' && $result->respuesta3=='si' && $result->respuesta4=='si' && $result->respuesta5=='si'){
			$estadojuego = 'GANÓ';
			$this->QuestionsModel->updateTrivia($estadojuego,$idregtrivia);
			redirect('/ganastes/', 'refresh');
		} else {
			$estadojuego = 'PERDIÓ';
			$this->QuestionsModel->updateTrivia($estadojuego,$idregtrivia);
			redirect('/conocenos-mas/', 'refresh');
		}

	}


	public function viewganastes(){
		$this->load->view('ganastes.php');
	}

	public function viewconocenosmas(){
		$this->load->view('conocenos-mas.php');
	}

}