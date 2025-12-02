<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->helper('form');
		$this->load->helper('url');
		$this->load->model('UserModel');
		$this->load->model('ProsesModel');
		$this->load->model('ReferensiModel');

		
	}
	function index() {
		
		if (date("H")<10) $selamat="Selamat Pagi";
		else if(date("H")<15) $selamat="Selamat Siang";
		else if (date("H")<18) $selamat="Selamat Sore";
		else $selamat="Selamat Malam";
		
		$data['judulpage']['title'] = 'Beranda';
		$data['selamat']=$selamat;
		$this->load->view('sites/Header',$data); 
		$this->load->view('sites/HomeView');
	}
	
	function not_found(){
		$this->load->view('NotFoundView');
	}
}
