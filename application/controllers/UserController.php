<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('form');
		$this->load->helper('url');
		$this->load->library(array('session', 'form_validation'));
		$this->load->model('ReferensiModel'); 
		$this->load->model('ProsesModel');
		$this->load->model('UserModel');
		
	}
	public function getKabupaten(){
		$prop=$this->input->get('prop');
		
		echo '<option value=""></option>';
		$sql="SELECT id,name FROM city WHERE province_id='$prop' ORDER BY name";
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			echo '<option value="'.$rw->id.'">'.$rw->name.'</option>';
		}
	}
	public function getKecamatan(){
		$prop=$this->input->get('prop');
		$kab=$this->input->get('kab');
		
		echo '<option value=""></option>';
		$sql="SELECT id,name FROM district WHERE city_id='$kab' AND province_id='$prop' ORDER BY name";
		
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			echo '<option value="'.$rw->id.'">'.$rw->name.'</option>';
		}
	}
	public function getKelurahan(){
		$prop=$this->input->get('prop');
		$kab=$this->input->get('kab');
		$kec=$this->input->get('kec');
		
		
		echo '<option value=""></option>';
		$sql="SELECT id,name FROM subdistrict WHERE province_id='$prop' AND city_id='$kab' AND district_id='$kec' ORDER BY name";
		
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			echo '<option value="'.$rw->id.'">'.$rw->name.'</option>';
		}
	}
	public function getBKB(){
		$prop=trim($this->input->get('prop'));
		$kab=trim($this->input->get('kab'));
		$kec=trim($this->input->get('kec'));
		$kel=trim($this->input->get('kel'));
		$q=$this->input->get('q');
		
		
		$sql="SELECT * FROM bkb_alamat_detail WHERE provinsi='$prop' AND kabupaten='$kab' AND kecamatan LIKE '%$kec%' AND kelurahan LIKE '%$kel%' AND namakelompok LIKE '%$q%' ORDER BY namakelompok";
		
		$answer=array();
		$query = $this->db->query($sql);
			foreach ($query->result() as $rw){
				$answer[] = array("id"=>$rw->id, "text"=>$rw->NamaKelompok);
			}

		echo json_encode($answer);
	}
	public function simpanManfaat(){
		//var_dump($_SESSION);
		
		$sql="UPDATE users SET isBerguna ='".$this->input->get('value')."' WHERE id='".$this->session->userdata('id')."'";
		$save = $this->db->query($sql);
	}
	public function simpanRating(){
		//var_dump($_SESSION);
		
		$sql="UPDATE users SET rating ='".$this->input->get('value')."' WHERE id='".$this->session->userdata('id')."'";
		$save = $this->db->query($sql);
	}
	public function regUser(){
				
		// captcha validation
		$this->load->library('securimage/securimage.php');
		// validasi captcha
		$securimage = new Securimage();
		/*
		if ($securimage->check($this->input->post('captcha')) == false) {
			$this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Captcha salah.</div>');
			redirect(base_url().'user/register');
			exit();
		}
		*/
		$captcha		= $this->input->post('g-recaptcha-response');
		$secretKey		= RECAPTCHA_SECRETEKEY;
		$ip 			= $_SERVER['REMOTE_ADDR'];
		
	    $response		= file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha."&remoteip=".$ip);
	    $responseKeys	= json_decode($response,true);
	    
	    if(intval($responseKeys["success"]) !== 1){
	        $this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Captcha salah.</div>');
			redirect(base_url().'user/register');
			exit();
	    }
		
		$data=array(
			'name'=>$this->input->post('nama'),
			'email'=>$this->input->post('email'),
			'nohp'=>$this->input->post('hp'),
			'password'=>password_hash(TOKEN_KKAONLINE.$this->input->post('cpwd'), PASSWORD_DEFAULT),
			'created_at'=>date("Y-m-d H:i:s"),
			'province_id'=>$this->input->post('prop'),
			'city_id'=>$this->input->post('kab'),
			'kecamatan_id'=>$this->input->post('kec'),
			'kelurahan_id'=>$this->input->post('kel'),
			'isbkb'=>$this->input->post('isbkb'),
			'nik'=>$this->input->post('nik'),
		);
		if ($this->input->post('bkb')!='' && $this->input->post('isbkb')=='Ya'){
			$data=array_merge($data,array('bkb'=>$this->input->post('bkb')));
		}
		
		
		$this->ProsesModel->insert_personal($data,'users');
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Bp/Ibu <b>'.$this->input->post('nama').'</b>, pendaftaran akun anda berhasil.</div>');
		redirect(base_url().'user/reginfo');
	}
	public function updateUser(){
				
		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url());
		}	
		
		$data=array(
			'name'=>$this->input->post('nama'),
			'updated_at'=>date("Y-m-d H:i:s"),
			'province_id'=>$this->input->post('prop'),
			'city_id'=>$this->input->post('kab'),
			'kecamatan_id'=>$this->input->post('kec'),
			'kelurahan_id'=>$this->input->post('kel'),
			'nik'=>$this->input->post('nik'),
			'isbkb'=>$this->input->post('isbkb'),
		);
		if ($this->input->post('bkb')!='' && $this->input->post('isbkb')=='Ya'){
			$data=array_merge($data,array('bkb'=>$this->input->post('bkb')));
		}
		
		
		$this->ProsesModel->update_personal($data,$this->session->userdata('id'),'users','id');
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Profil berhasil diubah.</div>');
		redirect(base_url().'user/profile');
	}
	
	public function reginfo(){
		
		if (date("H")<10) $selamat="Selamat Pagi";
		else if(date("H")<15) $selamat="Selamat Siang";
		else if (date("H")<18) $selamat="Selamat Sore";
		else $selamat="Selamat Malam";
		
		$data['action']='info';
		$data['judulpage']['title'] = 'Pendaftaran';
		$data['selamat']=$selamat;
		
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function checkEmail(){
		$email=$this->input->post('email');
		
		if ($email=='') echo(json_encode(true));
			else{
				$num=$this->ReferensiModel->LoadSQL("SELECT COUNT(*) judul FROM users WHERE email='$email'");
				if ($num>0) echo(json_encode(false));
					else echo(json_encode(true));
			}
		
	}
	public function checkHP(){
		$hp=$this->input->post('hp');
		
		if ($hp=='') echo(json_encode(true));
			else{
				$num=$this->ReferensiModel->LoadSQL("SELECT COUNT(*) judul FROM users WHERE nohp='$hp'");
				if ($num>0) echo(json_encode(false));
					else echo(json_encode(true));
			}
		
	}
	public function login(){

		// jika session ada redirect
		if( $this->session->userdata('isLoggedIn') ) {
			redirect(base_url());
		}	
		
		$data['action']='login';
		$data['judulpage']['title'] = 'Masuk';
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function subahPwd(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url());
		}	
		
		$data=array(
			'updated_at'=>date("Y-m-d H:i:s"),
			'password'=>password_hash(TOKEN_KKAONLINE.$this->input->post('cpwd'), PASSWORD_DEFAULT),
		);
		$this->ProsesModel->update_personal($data,$this->session->userdata('id'),'users','id');
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Password berhasil diubah.</div>');
		redirect(base_url().'user/ubahpwd');
	}
	public function ubahpwd(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url());
		}	
		
		
		
		$data['action']='ubahpwd';
		$data['judulpage']['title'] = 'Ubah Password';
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function profile(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url());
		}	
		
		$query = $this->db->get_where('users',array('id' => $this->session->userdata('id')));
		$rw=$query->row_array();
	
		
		$data['action']='profile';
		$data['judulpage']['title'] = 'Profil';
		$data['rw']=$rw;
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function stambahkka(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		
		$data=array(
			'user_id'=>$this->session->userdata('id'),
			'created_at'=>date("Y-m-d H:i:s"),
			'name'=>$this->input->post('nama'),
			'birthdate'=>$this->ReferensiModel->DMYtoYMD($this->input->post('tgl')),
			'jenis_kelamin'=>$this->input->post('jkel'),
			'weight'=>$this->input->post('berat'),
			'height'=>$this->input->post('tinggi'),
			'posyandu'=>$this->input->post('posyandu'),
			'nomor'=>$this->input->post('nomor'),
			'nik_anak'=>$this->input->post('nik'),
			'isposyandu'=>$this->input->post('ikut'),
			'isKms'=>$this->input->post('iskms'),			 
		);
		
		
		$this->ProsesModel->insert_personal($data,'children');
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Data berhasil ditambahkan.</div>');
		if ($this->input->post('kat')=='ppa')
			redirect(base_url().'user/ppa');			
			else
			redirect(base_url().'user/kka');
	}
	public function updatekka(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		$hid=$this->input->post('hid');
		$data=array(
			'updated_at'=>date("Y-m-d H:i:s"),
			'name'=>$this->input->post('nama'),
			'birthdate'=>$this->ReferensiModel->DMYtoYMD($this->input->post('tgl')),
			'jenis_kelamin'=>$this->input->post('jkel'),
			'weight'=>$this->input->post('berat'),
			'height'=>$this->input->post('tinggi'),
			'posyandu'=>$this->input->post('posyandu'),
			'nomor'=>$this->input->post('nomor'),
			'nik_anak'=>$this->input->post('nik'),
			'isposyandu'=>$this->input->post('ikut'),
			'isKms'=>$this->input->post('iskms'),	
		);
		
	
		
		$this->ProsesModel->update_personal($data,$hid,'children','md5(id)');
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Data berhasil diubah.</div>');
		
		if ($this->input->post('kat')=='ppa')
			redirect(base_url().'user/detilppa?tab=&hid='.$hid);			
			else
			redirect(base_url().'user/detilkka?tab=&hid='.$hid);
	}
	public function insertkka(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		// cek if exist
		$hid=$this->ReferensiModel->LoadSQL("SELECT hid judul FROM children_kka WHERE children_id='".$this->input->post('chid')."' AND umur='".$this->input->post('umur')."' AND tugas_id='".$this->input->post('taskid')."'");
		
		//var_dump($_POST);exit();
		
		$data=array(
				'tugas_id'=>$this->input->post('taskid'),
				'children_id'=>$this->input->post('chid'),
				'umur_pengisian'=>$this->input->post('umurjalan'),
			);


		if ($this->input->post('umur')!='') {
			$data=array_merge($data,array('umur'=>$this->input->post('umur')));

			// jika umur == tugas id, kesimpulan =>1.	Perkembangan anak sesuai usia usianya
			if ($this->input->post('umur')==$this->input->post('taskid'))
				$data=array_merge($data,array('kesimpulan'=>'Perkembangan anak sesuai usianya'));

			
		}else {

			// Jika tahap perkembangan tertentu selama 3 bulan berturut-turut tidak dapat dilaksanakan, maka urutan kesimpulan per bulanya sebagai berikut
			// cek umur terakhir pengisian
			$sql="SELECT MAX(umur_pengisian) judul FROM children_kka WHERE tugas_id='".$this->input->post('taskid')."' AND children_id='".$this->input->post('chid')."' AND status IS NULL";
			$umurbelum=$this->ReferensiModel->LoadSQL($sql);
			
			$numtdkbisa=0;			
			if ($umurbelum>0){
				$umur1=$umurbelum;
				$umur2=$umurbelum-1;
				$umur3=$umurbelum-2;
				$sql="SELECT COUNT(*) judul FROM children_kka WHERE children_id='".$this->input->post('chid')."' AND tugas_id='".$this->input->post('taskid')."' AND status IS NULL AND umur IN('".$umur1."','".$umur2."','".$umur3."')";
				$numtdkbisa=$this->ReferensiModel->LoadSQL($sql);
			}
			

			if ($numtdkbisa<1) $kesimpulan="Perkembangan belum optimal, Lakukan stimulasi perkembangan";
			elseif($numtdkbisa==1) $kesimpulan="Perkembangan belum optimal, Lanjutkan stimulasi perkembangan";
			else $kesimpulan="Perkembangan Anak Tidak Sesuai dengan Usianya, Konsultasikan dengan anak ke Fasilitas Kesehatan terdekat";
			

			$data=array_merge($data,array('umur'=>$this->input->post('umurjalan'),'kesimpulan'=>$kesimpulan));
		}
		if ($this->input->post('ckstatus')!='') $data=array_merge($data,array('status'=>$this->input->post('ckstatus')));
		if ($hid==''){
			$data=array_merge($data,array('creationdate'=>date("Y-m-d H:i:s")));
			$this->ProsesModel->insert_personal($data,'children_kka');
		}else{
			$data=array_merge($data,array('updateddate'=>date("Y-m-d H:i:s")));
			$this->ProsesModel->update_personal($data,$hid,'children_kka','hid');
		}
		
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Data berhasil disimpan.</div>');
		redirect(base_url().'user/detilkka?tab=&hid='.md5($this->input->post('chid')));
	}
	public function stambahppa(){
		//var_dump($_POST);
		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		// cek if exist
		$childid=$this->ReferensiModel->LoadSQL("SELECT id judul FROM children WHERE md5(id)='".$this->input->post('childid')."'");
		$hid=$this->input->post('hid');
		//var_dump($_POST);exit();
		
		$data=array(
				'tgl_pengukuran'=>$this->ReferensiModel->DMYtoYMD($this->input->post('tgl')),
				'berat'=>$this->input->post('berat'),
				'tinggi'=>$this->input->post('tinggi'),
				'cara_ukur'=>$this->input->post('cara'),
				'pengisian'=>$this->input->post('pengisian'),
				'children_id'=>$childid,
			);
		
		if ($hid==''){
			$data=array_merge($data,array('creation_date'=>date("Y-m-d H:i:s"),'created_by'=>$this->session->userdata('userName')));	
			$this->ProsesModel->insert_personal($data,'children_ppa');
		}else{
			$data=array_merge($data,array('updated_date'=>date("Y-m-d H:i:s")));
			$this->ProsesModel->update_personal($data,$hid,'children_ppa','hid');
		}
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Data berhasil disimpan.</div>');
		redirect(base_url().'user/detilppa?tab=&hid='.$this->input->post('childid'));
	}
	public function del_pengukuran(){
		
		
		$data=$this->input->post('hid');
		$this->db->where_in('hid', $data);
        $this->db->delete('children_ppa');
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Data berhasil dihapus.</div>');
	}
	public function del_anak(){
		
		
		$data=$this->input->post('hid');
		
		$this->db->where('md5(id)', $data);
        $this->db->delete('children');
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Data berhasil dihapus.</div>');
	}
	public function editppa(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		
		$query = $this->db->get_where('children',array('md5(id)' => $this->input->get('childid')));
		$rw=$query->row_array();
	
		$query = $this->db->get_where('children_ppa',array('hid' => $this->input->get('hid')));
		$row=$query->row_array();
		
		
		
		$data['action']='editppa';
		$data['judulpage']['title'] = 'Ubah Data Pengukuran';
		$data['rw']=$rw;
		$data['row']=$row;
		$data['hid']=$this->input->get('hid');
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function tambahppa(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		
		$query = $this->db->get_where('children',array('md5(id)' => $this->input->get('childid')));
		$rw=$query->row_array();
	
		
		$data['action']='tambahppa';
		$data['judulpage']['title'] = 'Tambah Data Pengukuran';
		$data['rw']=$rw;
		$data['hid']=$this->input->get('hid');
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function tambahkka(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		
		$query = $this->db->get_where('users',array('id' => $this->session->userdata('id')));
		$rw=$query->row_array();
	
		
		$data['action']='tambahkka';
		$data['judulpage']['title'] = 'Tambah Data Anak';
		$data['rw']=$rw;
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function detilppa(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		
		$query = $this->db->get_where('children',array('md5(id)' => $this->input->get('hid')));
		$rw=$query->row_array();
		
		//var_dump($rw);
		
		$umur=$this->ReferensiModel->LoadSQL("SELECT TIMESTAMPDIFF(MONTH, birthdate, now() ) judul FROM children WHERE md5(id)='".$this->input->get('hid')."'");
		
		$data['action']='detilppa';
		$data['judulpage']['title'] = 'Detil Pemantauan Pertumbuhan Anak';
		$data['rw']=$rw;
		$data['umur']=$umur;
		
		
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function detilkka(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		
		$query = $this->db->get_where('children',array('md5(id)' => $this->input->get('hid')));
		$rw=$query->row_array();
		
		//var_dump($rw);
		
		$umur=$this->ReferensiModel->LoadSQL("SELECT TIMESTAMPDIFF(MONTH, birthdate, now() ) judul FROM children WHERE md5(id)='".$this->input->get('hid')."'");
		
		$data['action']='detilkka';
		$data['judulpage']['title'] = 'Detil Kartu Kembang Anak';
		$data['rw']=$rw;
		$data['umur']=$umur;
		
		
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function kka(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		
		$query = $this->db->get_where('users',array('id' => $this->session->userdata('id')));
		$rw=$query->row_array();
	
		
		$data['action']='kka';
		$data['judulpage']['title'] = 'Kartu Kembang Anak';
		$data['rw']=$rw;
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function ppa(){

		// jika session ada redirect
		if(!$this->session->userdata('isLoggedIn') ) {
			redirect(base_url().'user/login');
		}	
		
		$query = $this->db->get_where('users',array('id' => $this->session->userdata('id')));
		$rw=$query->row_array();
	
		
		$data['action']='ppa';
		$data['judulpage']['title'] = 'Pemantauan Pertumbuhan Anak';
		$data['rw']=$rw;
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function register(){
		//$this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Username/Password salah.</div>');		
		$data['action']='register';
		$data['judulpage']['title'] = 'Daftar';
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function resetPwd(){
		$query = $this->db->get_where('users', array('email' => $this->input->post('email')));
		$rw=$query->row();
		if (empty($rw)){
			$this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Email tidak terdaftar.</div>');
		
		}else{
			$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Tautan untuk merubah password sudah dikirim ke Email, cek email anda dan ikuti langkah-langkah nya.</div>');
			
			// set email_verified_at null
			$sql="UPDATE users SET email_verified_at=NULL WHERE email='".$rw->email."'";
			$save=$this->db->query($sql);
			
			$this->load->library('PHPMailer_load'); //Load Library PHPMailer
			
			$mail = $this->phpmailer_load->load(); // Mendefinisikan Variabel Mail
			$mail->isSMTP();  // Mengirim menggunakan protokol SMTP
			$mail->Host = 'smtp.gmail.com'; // Host dari server SMTP
			$mail->SMTPAuth = true; // Autentikasi SMTP
			$mail->Username = 'jargas.pgn2019@gmail.com';
			//$mail->Password = 'J4rg4spgn';
			$mail->Password = 'nsebqptrmrhwuthe';
			$mail->SMTPSecure = 'tls';
			$mail->Port = 587;
			$mail->SMTPAutoTLS = false;
			$mail->SMTPDebug = 1;  
			

			
			$subject = 'Link reset password';
			$from = 'admin@kkaonline.com';
			
			$url=base_url()."user/linkreset?tokenlink=".md5(TOKEN_KKAONLINE.$rw->email);
			
			$message = '<html><body>';
			$message .= 'Kepada Yth Saudara/Saudari<br>';
			$message .= '<b>'.$rw->name.'</b><br><br>';
			$message .= 'Ada permintaan reset password aplikasi KKA Online, klik:<br><br>';
			$message .= '<a href="'.$url.'">Link berikut</a> untuk mereset password<br><br>';
			
			$message .= '<b>Terimakasih</b>';
			$message .= '</body></html>';
		
			$mail->setFrom('noreply@kkaonline.com', $subject); // Sumber email
			$mail->addAddress($rw->email,$rw->name); // Masukkan alamat email dari variabel $email
			$mail->Subject = $subject; // Subjek Email
			$mail->msgHtml($message); // Isi email dengan format HTML


			if (!$mail->send()) {
					echo "Mailer Error: " . $mail->ErrorInfo;
				} else {
					echo "Message sent to:".$this->input->post('email');
				}
		}
		redirect(base_url().'user/forgetpwd');
	}
	public function subresetPwd(){
		$data=array(
			'password'=>password_hash(TOKEN_KKAONLINE.$this->input->post('cpwd'), PASSWORD_DEFAULT),
			'email_verified_at'=>date("Y-m-d H:i:s")
		);
		$this->ProsesModel->update_personal($data,$this->input->post('tokenlink'),'users',"md5(CONCAT('".TOKEN_KKAONLINE."',email))");
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Password berhasil dirubah, silahkan Login.</div>');
			
		redirect(base_url().'user/forgetpwd');
	}
	public function forgetpwd(){
		//$this->session->set_flashdata('response','<div class="alert alert-card alert-danger" role="alert">Username/Password salah.</div>');		
		$data['action']='forgetpwd';
		$data['judulpage']['title'] = 'Lupa Password';
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	public function linkreset(){
		$data['action']='linkreset';
		$data['judulpage']['title'] = 'Reset Password';
		$this->load->view('sites/Header',$data); 
		$this->load->view('user/UserView',$data);
	}
	
	
}
