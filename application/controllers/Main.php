<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function __construct(){
		parent::__construct();
		$this->load->helper('form');
		$this->load->helper('url');
		$this->load->model('UserModel');
		$this->load->model('ProsesModel');
		$this->load->model('ReferensiModel');

		
		if( !$this->session->userdata('isLoggedInAdmin') ) {
			redirect('login/show_login');
		}else{
			
			// validasi apakah admin, jika bukan admin validasi apakah mempunyai hak akses ke page
			//var_dump($_SESSION);
			//exit();
			$fullurl= $_SERVER['REQUEST_URI'];
			//die($fullurl.':'.strpos($fullurl,'modal'));
			if ($this->session->userdata('leveluser')!='Administrator' && strpos($fullurl,'modal')== FALSE && strpos($fullurl,'show_main' )== FALSE && strpos($fullurl,'not_found' )== FALSE && strpos($fullurl,'skp' )== FALSE && strpos($fullurl,'pk' )== FALSE && strpos($fullurl,'datautama' )== FALSE && strpos($fullurl,'notifikasi' )== FALSE && strpos($fullurl,'cuti' )== FALSE){
				$urlmenu=$_SERVER['QUERY_STRING'];
				//$urlmenu=$_SERVER['REQUEST_URI'];
				
				$pos=strpos($urlmenu,"&");
				if ($pos>0) {
					$urlmenu=substr($urlmenu,0,$pos);	
				}
				$sql="SELECT * FROM menus_roles_lines a JOIN menus_roles b ON a.hid_roles=b.hid JOIN menus c ON c.hid=a.hid_menus WHERE b.nama_role='".$this->session->userdata('roles')."' AND mlink LIKE '%".$urlmenu."%'";
				//die($sql);
				$query = $this->db->query($sql);
				$num=0;
				foreach ($query->result() as $rw){
					$num++;
				}
				if ($num<1) redirect('/login/show_login');
			}
			
		}
		
	}
	function show_main() {
		//$this->load->model('post_m');
		

		// Get some data from the user's session
		/*
		$user_id = $this->session->userdata('id');
		$is_admin = $this->session->userdata('isAdmin');
		$team_id = $this->session->userdata('teamId');
		
		//var_dump($_SESSION);
		if ($this->session->userdata('leveluser')=='') {
			$data['action']=$this->input->get('action');
			$this->load->view('PKBView',$data);
			
		}else
		*/
		
		$this->load->view('MainView');
		
			
	}
	
	
	function not_found(){
		$this->load->view('NotFoundView');
	}
}
