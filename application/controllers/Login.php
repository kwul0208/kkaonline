<?php

class Login extends CI_Controller {

    
	function __construct()
    {
        // this is your constructor
        parent::__construct();
        $this->load->helper('form');
        $this->load->helper('url');
		$this->load->model('UserModel');
		$this->load->model('ReferensiModel');
    }
	
	function index() {
	    $this->show_login(false);

    }

    function authUser() {
		$email = $this->input->post('email');
        $pass  = $this->input->post('pwd');		
        $token = $this->input->post('csrf_token');
		
		
			
		if( $email && $pass && $this->UserModel->validate_user($email,$pass) && $this->UserModel->checkToken($token, 'sig_in')) {
			redirect(base_url());
		} else {
			// Otherwise show the login screen with an error message.				
			$this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Username/Password salah.</div>');
			redirect(base_url().'user/login');
		}
	}
	function authLogin() {
        // Create an instance of the user model
       	$this->load->library('securimage/securimage.php');

        // Grab the email and password from the form POST
        $email = $this->input->post('username');
        $pass  = $this->input->post('password');
        $token = $this->input->post('csrf_token');
		
		
		// validasi rang 5 menit apakah masih ada 
		$time       = time();
		$time_check = $time-300;
		/*
		$sql="SELECT COUNT(*) judul FROM sessions WHERE AccesTime>$time_check AND Username='$email'";	
		$num=$this->ReferensiModel->LoadSQL($sql);
		if ($num>0) {
			 $this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Akun sedang dipakai ditempat yang lain, mohon logout dulu.</div>');
			redirect('login/show_login');
			exit();
		}
		*/
		// validasi captcha
		$securimage = new Securimage();
				
		//var_dump($securimage->check($this->input->post('user-captcha')));
		
		
		if ($securimage->check($this->input->post('user-captcha')) == false) {
			$this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Captcha salah.</div>');
			redirect('login/show_login');
			exit();
		}
		
		
			
        //Ensure values exist for email and pass, and validate the user's credentials
        if( $email && $pass && $this->UserModel->validate_admin($email,$pass) && $this->UserModel->checkToken($token, 'sig_in')) {
            // If the user is valid, redirect to the main view
            redirect('admin/show_main');
        } else {
            // Otherwise show the login screen with an error message.
			
            $this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Username/Password salah.</div>');
			redirect('login/show_login');
        }
    }
	 function securimage() {
		$this->load->library('securimage/securimage.php');
		$img = new Securimage();
		$img->show(); // alternate use:  $img->show('/path/to/background.jpg');
	}

    function show_login( $show_error = false ) {
        $this->load->model('UserModel');	
        $data['error'] = $show_error;
		
		if( $this->session->userdata('isLoggedInAdmin') ) {
			redirect('admin/show_main');
        }
		
		
		$this->load->view('admin/LoginView',$data);
		//redirect('LoginView');
    }

    function logout() {	  
		$this->session->sess_destroy();
		redirect(base_url());
    }
	function signout() {	  
		$this->session->sess_destroy();
		redirect(base_url().'login/index');
    }

    function showphpinfo() {
        echo phpinfo();
    }


}