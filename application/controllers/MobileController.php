<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MobileController extends CI_Controller {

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
	public function stambahanak(){
		$data=array(
			'user_id'=>$this->input->post('userid'),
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
		
		if ($this->input->post('bkb')!=''){
			$data=array_merge($data,array('bkb'=>$this->input->post('bkb')));
		}
		
		$this->ProsesModel->insert_personal($data,'children');
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Data berhasil ditambahkan.</div>');
		redirect(base_url().'mobile/tambahanakinfo');			
			
	}
	public function submitRegUser(){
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
		redirect(base_url().'mobile/reginfo');
		
	}
	public function loginUser(){
		$json = file_get_contents('php://input');
		$hasil=array();
	 
		// decoding the received JSON and store into $obj variable.
		$obj = json_decode($json,true);
			
		// Populate User email from JSON $obj array and store into $email.		
		$token	= $obj['token']; 
		$username	= $obj['username'];
		$pwd	= $obj['pwd'];		
		
		if ($token!=TOKEN_KKAONLINE) {
			$hasil=array("status"=>"0","msg"=>"Token salah.");
			header('Content-Type: application/json');
			echo json_encode($hasil);
			exit();
		}
		
		$this->db->from('users');
		$this->db->where('email',$username);
		$login = $this->db->get()->result();
		
		if ( is_array($login) && count($login) == 1 ) {
			// cek pwd
			$this->details = $login[0];
			$pass_hash  = $this->details->password;
			// validasi password hash
			if (password_verify(TOKEN_KKAONLINE.$pwd, $pass_hash)) {
				$this->update_lastlogin($this->details->id);
				$hasil=array("status"=>"1","msg"=>"Login berhasil",'id'=>$this->details->id,'userName'=>$this->details->nohp,'fullName'=>$this->details->name);
					
				
			}else $hasil=array("status"=>"0","msg"=>"Username atau Password Anda Salah.");
		} else{ 		
			// cek berdasarkan mp hp
			$this->db->from('users');
			$this->db->where('nohp',$username);
			$login = $this->db->get()->result();
			
						
			if ( is_array($login) && count($login) == 1 ) {
				// cek pwd
				$this->details = $login[0];
				$pass_hash  = $this->details->password;
				
				//echo 'pwd:'.$pass_hash.',password:'.$pwd.',ver:'.password_verify($obj['pwd4'], $pass_hash);
				
				
				// validasi password hash
				if (password_verify(TOKEN_KKAONLINE.$pwd, $pass_hash)) {
					$this->update_lastlogin($this->details->id);
					$hasil=array("status"=>"1","msg"=>"Login berhasil",'id'=>$this->details->id,'userName'=>$this->details->nohp,'fullName'=>$this->details->name);
					
				}else $hasil=array("status"=>"0","msg"=>"Username atau Password Anda Salah.");
			}else
				$hasil=array("status"=>"0","msg"=>"Username atau Password Anda Salah.");
		}
		
		
		
		header('Content-Type: application/json');
	    echo json_encode($hasil);
	}
	public function update_lastlogin($user_id) {
	  
	  $sql="UPDATE users SET last_login_date=NOW() WHERE id='$user_id'";
	  $save=$this->db->query($sql);
	  
    }
	public function hashPwd(){
		//TOKEN_KKAONLINE
		$json = file_get_contents('php://input');
		$hasil=array();
	 
		// decoding the received JSON and store into $obj variable.
		$obj = json_decode($json,true);
			
		// Populate User email from JSON $obj array and store into $email.		
		$token	= $obj['token']; 
		$pwd	= $obj['pwd']; 
		
		
		if ($token!=TOKEN_KKAONLINE) {
			$hasil=array("status"=>"0","msg"=>"Token salah.");
			header('Content-Type: application/json');
			echo json_encode($hasil);
			exit();
		}
		
		$passwordhash=password_hash(TOKEN_KKAONLINE.$pwd, PASSWORD_DEFAULT);
		
		$hasil=array('pwdhass'=>$passwordhash);
		header('Content-Type: application/json');
	    echo json_encode($hasil);
		
	}
	public function banner(){
		$hasil[]=array(
			"image"=>base_url()."assets/banner/banner1new.jpg","desc"=>"Banner 1"
		);
		$hasil[]=array(
			"image"=>base_url()."assets/banner/banner2.jpg","desc"=>"Banner 2"
		);
		header('Content-Type: application/json');
	    echo json_encode($hasil);
		
	}
	public function dataAnak(){	
		
		$json = file_get_contents('php://input');
		$hasil=array();
	 
		// decoding the received JSON and store into $obj variable.
		$obj = json_decode($json,true);
			
		// Populate User email from JSON $obj array and store into $email.		
		$token	= $obj['token']; 
		$userid	= $obj['userid']; 
		
		
		if ($token!=TOKEN_KKAONLINE) {
			$hasil=array("status"=>"0","msg"=>"Token salah.");
			header('Content-Type: application/json');
			echo json_encode($hasil);
			exit();
		}
		
		$sql="SELECT a.*,TIMESTAMPDIFF(MONTH, birthdate, now() ) umur,CASE WHEN jenis_kelamin='Laki-laki' THEN '#man-1' ELSE '#woman-1' END icons,DATE_FORMAT(birthdate,'%d %b %Y') tgllahir,
				b.NamaKelompok
 				FROM children a 
                JOIN users u ON a.user_id=u.id
				LEFT JOIN bkb_alamat_detail b ON u.bkb=b.id
				WHERE user_id='$userid' ORDER BY birthdate";
								
		$cn=$this->db->query($sql);
		$hasil=$cn->result();
		
		
		header('Content-Type: application/json');
	    echo json_encode($hasil);
		
	}
	public function notifKKA(){	
		
		$json = file_get_contents('php://input');
		$hasil=array();
	 
		// decoding the received JSON and store into $obj variable.
		$obj = json_decode($json,true);
			
		// Populate User email from JSON $obj array and store into $email.		
		$token	= $obj['token']; 
		$userid	= $obj['userid']; 
		
		
		if ($token!=TOKEN_KKAONLINE) {
			$hasil=array("status"=>"0","msg"=>"Token salah.");
			header('Content-Type: application/json');
			echo json_encode($hasil);
			exit();
		}
		
		$sql="SELECT b.*,DATE_ADD(b.birthdate, INTERVAL nextumur MONTH) nextnotif,CONCAT('Waktu penginputan kartu kembang anak anda, ',namaanak,', untuk umur ',nextumur,' bulan, akan jatuh pada tanggal ',DATE_FORMAT(DATE_ADD(b.birthdate, INTERVAL nextumur MONTH),'%d %b %Y')) info, 
DATE_SUB(DATE_ADD(b.birthdate, INTERVAL nextumur MONTH), INTERVAL 3 DAY) tglmulainotif1,
DATE_SUB(DATE_ADD(b.birthdate, INTERVAL nextumur MONTH), INTERVAL 2 DAY) tglmulainotif2,
DATE_SUB(DATE_ADD(b.birthdate, INTERVAL nextumur MONTH), INTERVAL 1 DAY) tglmulainotif3
  FROM (
SELECT a.*,(SELECT umur FROM tugas_kka WHERE umur >a.tugasid ORDER BY umur ASC LIMIT 1) nextumur,name namaanak FROM (
SELECT children_id,MAX(tugas_id) tugasid,b.birthdate,b.name FROM children_kka a JOIN children b ON a.children_id=b.id WHERE user_id='$userid' GROUP BY children_id,b.birthdate,b.name
) a ) b ";
								
		$cn=$this->db->query($sql);
		$hasil=$cn->result();
		
		
		header('Content-Type: application/json');
	    echo json_encode($hasil);
		
	}
	public function detilAnak(){	
		
		$json = file_get_contents('php://input');
		$hasil=array();
	 
		// decoding the received JSON and store into $obj variable.
		$obj = json_decode($json,true);
			
		// Populate User email from JSON $obj array and store into $email.		
		$token	= $obj['token']; 
		$userid	= $obj['userid']; 
		$childid= $obj['childid']; 
		
		
		if ($token!=TOKEN_KKAONLINE) {
			$hasil=array("status"=>"0","msg"=>"Token salah.");
			header('Content-Type: application/json');
			echo json_encode($hasil);
			exit();
		}
		
		$sql="SELECT a.*,TIMESTAMPDIFF(MONTH, birthdate, now() ) umur,CASE WHEN jenis_kelamin='Pria' THEN '#man-1' ELSE '#woman-1' END icons,DATE_FORMAT(birthdate,'%d %b %Y') tgllahir,
				b.NamaKelompok
 				FROM children a 
				LEFT JOIN bkb_alamat_detail b ON a.bkb=b.id	
				WHERE user_id='$userid' AND a.id='$childid' ORDER BY birthdate";
								
		$cn=$this->db->query($sql);
		$hasil=$cn->row();
		
		
		header('Content-Type: application/json');
	    echo json_encode($hasil);
		
	}
	public function tambahanakinfo(){	
		$data['action']='tambahanakinfo';
		
		$data['judulpage']['title'] = 'Tambah Anak Info';
		$this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/TambahAnakView',$data);
	}
	public function reginfo(){	
		$data['action']='reginfo';
		if (date("H")<10) $selamat="Selamat Pagi";
		else if(date("H")<15) $selamat="Selamat Siang";
		else if (date("H")<18) $selamat="Selamat Sore";
		else $selamat="Selamat Malam";
		
		$data['selamat']=$selamat;
		$data['judulpage']['title'] = 'Registrasi Info';
		$this->load->view('sites/HeaderMobile',$data);  
		$this->load->view('mobile/RegUserView',$data);
	}
	public function regUser(){
		$data['action']='reguser';
		$data['judulpage']['title'] = 'Registrasi User';
		$this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/RegUserView',$data);
	}
	public function tambahAnak(){
		
		// validasi token
		$tokenval=$this->input->get('token');	
		$userid=$this->input->get('userid');
			
		$data['action']='tambahanak';
		$data['judulpage']['title'] = 'Tambah Anak';
		$data['tokenval']=$tokenval;
		$data['userid']=$userid;
		$this->load->view('sites/HeaderMobile',$data);  
		$this->load->view('mobile/TambahAnakView',$data);
	}
	public function profilUser(){
		
		// validasi token
		$tokenval=$this->input->get('token');	
		$userid=$this->input->get('userid');
		
		$query = $this->db->get_where('users',array('id' => $userid));
		$rw=$query->row_array();
		
			
		$data['action']='profiluser';
		$data['judulpage']['title'] = 'Profil User';
		$data['tokenval']=$tokenval;
		$data['userid']=$userid;
		$data['rw']=$rw;
		
		$this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/ProfilView',$data);
	}
	public function basisWilayah(){
	    // validasi token
		$tokenval=$this->input->get('token');	
		$userid=$this->input->get('userid');
		
		$query = $this->db->get_where('users',array('id' => $userid));
		$rw=$query->row_array();
		
			
		$data['action']='about';
		$data['judulpage']['title'] = 'Basis Wilayah';
		$data['tokenval']=$tokenval;
		$data['userid']=$userid;
		$data['rw']=$rw;
		//var_dump($rw);
		
		$this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/BasisWilayahView',$data);
	}
	public function dataBKB(){
	    // validasi token
		$tokenval=$this->input->get('token');	
		$userid=$this->input->get('userid');
		$action=$this->input->get('action');	
		
		
		$query = $this->db->get_where('users',array('id' => $userid));
		$rw=$query->row_array();
		
			
		$data['action']=$action;
		$data['judulpage']['title'] = 'Data BKB';
		$data['tokenval']=$tokenval;
		$data['userid']=$userid;
		$data['rw']=$rw;
		//var_dump($rw);
		
		$this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/DataBKBView',$data);
	}
	public function about(){
		
		// validasi token
		$tokenval=$this->input->get('token');	
		$userid=$this->input->get('userid');
		
		$query = $this->db->get_where('users',array('id' => $userid));
		$rw=$query->row_array();
		
			
		$data['action']='about';
		$data['judulpage']['title'] = 'Tentang Kami';
		$data['tokenval']=$tokenval;
		$data['userid']=$userid;
		$data['rw']=$rw;
		//var_dump($rw);
		
		$this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/AboutView',$data);
	}
	public function simpanManfaat(){
		//var_dump($_SESSION);
		
		$sql="UPDATE users SET isBerguna ='".$this->input->get('value')."' WHERE id='".$this->input->get('userid')."'";
		$save = $this->db->query($sql);
	}
	public function simpanRating(){
		//var_dump($_SESSION);
		
		$sql="UPDATE users SET rating ='".$this->input->get('value')."' WHERE id='".$this->input->get('userid')."'";
		$save = $this->db->query($sql);
	}
	public function profilAnak(){
		
		// validasi token
		$tokenval=$this->input->get('token');	
		$childid=md5($this->input->get('childid'));
	
		
		$query = $this->db->get_where('children',array('md5(id)' => $childid));
		$rw=$query->row_array();
		
				
		$umur=$this->ReferensiModel->LoadSQL("SELECT TIMESTAMPDIFF(MONTH, birthdate, now() ) judul FROM children WHERE md5(id)='".$childid."'");
		
		$data['action']='profilanak';
		$data['judulpage']['title'] = 'Detil Kartu Kembang Anak';
		$data['rw']=$rw;
		$data['umur']=$umur;
		$data['tokenval']=$tokenval;
		
		
	    $this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/ProfilAnakView',$data);
	}
	public function updatekka(){

		// jika session ada redirect
		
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
		
	
		
		$this->ProsesModel->update_personal($data,$hid,'children','id');
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Data berhasil diubah.</div>');
		
		redirect(base_url().'mobile/profilAnak?token='.TOKEN_KKAONLINE.'&tab=&childid='.$this->input->post('hid'));
	}
	public function profilInfo(){
		
		$data['action']='profilinfo';
		if (date("H")<10) $selamat="Selamat Pagi";
		else if(date("H")<15) $selamat="Selamat Siang";
		else if (date("H")<18) $selamat="Selamat Sore";
		else $selamat="Selamat Malam";
		
		$data['selamat']=$selamat;
		$data['judulpage']['title'] = 'Profil Info';
		$this->load->view('sites/Header',$data); 
		$this->load->view('mobile/ProfilView',$data);
	}
	public function grafikAnak(){
		echo '<iframe src="'.base_url().'mobile/grafikifr?childid='.$this->input->get('childid').'&token='.$this->input->get('token').'" frameborder="0" allowfullscreen
      style="width:1600px;height:100%;"></iframe>';
	}
	public function grafikifr(){
		
		$tokenval=$this->input->get('token');	
		$childid=md5($this->input->get('childid'));
		
		$query = $this->db->get_where('children',array('md5(id)' => $childid));
		$rw=$query->row_array();
		
				
		$umur=$this->ReferensiModel->LoadSQL("SELECT TIMESTAMPDIFF(MONTH, birthdate, now() ) judul FROM children WHERE md5(id)='".$childid."'");
		
		$data['action']='grafik';
		$data['judulpage']['title'] = 'Grafik KKA';
		$data['rw']=$rw;
		$data['umur']=$umur;
		$data['tokenval']=$tokenval;
		
		$this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/GrafikView',$data);
	}
	public function updateUser(){
				
		
		
		$data=array(
			'name'=>$this->input->post('nama'),
			'updated_at'=>date("Y-m-d H:i:s"),
			'province_id'=>$this->input->post('prop'),
			'city_id'=>$this->input->post('kab'),
			'kecamatan_id'=>$this->input->post('kec'),
			'kelurahan_id'=>$this->input->post('kel'),
			//'kms'=>$this->input->post('kms'),
			'nik'=>$this->input->post('nik'),
			'isbkb'=>$this->input->post('isbkb'),
		);
		if ($this->input->post('bkb')!='' && $this->input->post('isbkb')=='Ya'){
			$data=array_merge($data,array('bkb'=>$this->input->post('bkb')));
		}
		
		
		$this->ProsesModel->update_personal($data,$this->input->post('userid'),'users','id');
		
		
		$this->session->set_flashdata('response','<div class="alert alert-card alert-success" role="alert">Profil berhasil diubah.</div>');
		redirect(base_url().'mobile/profilInfo');
	}
	public function kkaAnak(){
		 
		
		// jika token tidak sesua
		if($this->input->get('token')!=TOKEN_KKAONLINE ) {
			exit();
		}	
		
		$childid=md5($this->input->get('childid'));
		
		$query = $this->db->get_where('children',array('md5(id)' => $childid));
		$rw=$query->row_array();
		
		//var_dump($rw);
		
		$umur=$this->ReferensiModel->LoadSQL("SELECT TIMESTAMPDIFF(MONTH, birthdate, now() ) judul FROM children WHERE md5(id)='".$childid."'");
		
		$data['action']='detilkka';
		$data['judulpage']['title'] = 'Detil Kartu Kembang Anak';
		$data['rw']=$rw;
		$data['umur']=$umur;
		
		$this->load->view('sites/HeaderMobile',$data); 
		$this->load->view('mobile/KKAAnakView',$data);
	}
	public function insertkka(){

		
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
		redirect(base_url().'mobile/kkaAnak?token='.TOKEN_KKAONLINE.'&tab=&childid='.$this->input->post('chid'));
	}
	
}
