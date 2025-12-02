<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MasterController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('form');
		$this->load->helper('url');
		$this->load->library(array('session', 'form_validation'));
		$this->load->model('ReferensiModel'); 
		$this->load->model('ProsesModel');
		$this->load->model('UserModel');
		$this->load->model('UserSintaModel');
		
		$urlmenu=str_replace(base_url(),'','http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
		
		if( !$this->session->userdata('isLoggedInAdmin') ) {
			redirect('/login/show_login');
		}else{
			// cek apakah admin
			if ($this->session->userdata('authAdmin')!='Super Administrator' && ($urlmenu=='master/kamus' || $urlmenu=='master/jenjang' || $urlmenu=='master/periode')){
				redirect('/login/show_login');
			}
		}
		//$urlmenu=str_replace(base_url(),'','http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
		//$this->ReferensiModel->insert_logs('',$this->session->userdata('userName'),'',$urlmenu);

	}
	public function modal(){
		$hid=$this->input->get('hid');
		$data['action']=$this->input->get('action');
		$data['hid']=$hid;
		
		$this->load->view('admin/ModalMasterView',$data);
	}
	public function users_list()
    {
		
        $list = $this->UserSintaModel->get_datatables();
        $data = array();
        $no = $_GET['start'];
        foreach ($list as $users) {
            $no++;
            $row = array();
            $row[] = $users->id;
            $row[] = $users->email;
            $row[] = $users->name;
            $row[] = $users->nohp;
            $row[] = $users->provinsi;
			$row[] = $users->tglregister;
			$row[] = $users->logindate;
			$row[] = $users->id;
            $data[] = $row;
        }
 
        $output = array(
                        "draw" => $_GET['draw'],
                        "recordsTotal" => $this->UserSintaModel->count_all(),
                        "recordsFiltered" => $this->UserSintaModel->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
    }
	public function update_users(){
		
		$data=array(
			'updated_at'=>date("Y-m-d H:i:s"),
			'email'=>$this->input->post('email'),
			'nohp'=>$this->input->post('nohp')
		);
		
		if ($this->input->post('cpwd')!=''){
			$data=array_merge($data,array('password'=>password_hash(TOKEN_KKAONLINE.$this->input->post('cpwd'), PASSWORD_DEFAULT)));
		}
		$this->ProsesModel->update_personal($data,$this->input->post('hid'),'users','id');
		
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil diupdate. </div>');
		redirect(base_url().'master/users');
	}
	public function add_users(){
		
				
		$hid=$this->input->post('hid');
		
		$data=array(
			'username'=>$this->input->post('uname'),
			'fullname'=>$this->input->post('fname'),
			'password'=>md5($this->input->post('cpwd')),
			'auth'=>$this->input->post('roles'),			
		);
		
		if (!empty($this->input->post('province'))){
			$data=array_merge($data,array('province_id'=>$this->input->post('province'),));
		}
		
		if ($hid==''){
			$this->ProsesModel->insert_personal($data,'admin');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil ditambahkan. </div>');
		}else{
			$this->ProsesModel->update_personal($data,$hid,'admin','hid');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil diupdate. </div>');
		}
		
		
		redirect(base_url().'master/admin');
	}
	public function add_kategori(){
		
				
		$hid=$this->input->post('hid');
		
		$data=array(
			'kategori'=>$this->input->post('nama'),
		);
		if ($hid==''){
			$this->ProsesModel->insert_personal($data,'categories');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil ditambahkan. </div>');
		}else{
			$this->ProsesModel->update_personal($data,$hid,'categories','hid');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil diupdate. </div>');
		}
		
		
		redirect(base_url().'master/kategori');
	}
	public function del_penilai(){
		
		$data=$this->input->post('hid');
		$this->db->where_in('hid', $data);
        $this->db->delete('penilai');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dihapus. </div>');
		
	}
	
	public function add_bantuan(){
		$hid=$this->input->post('hid');
		$username=$this->session->userdata('userName');
		//var_dump($_POST);
		
		$data=array(
			'Judul'=>$this->input->post('nama'),
			'Deskripsi'=>$this->input->post('isi'),
		);
		
		if (empty($hid)){
			$data2=array(
				'CreationDate'=>date("Y-m-d H:i:s"),
				'CreatedBy'=>$username,						
			);	
			$data=array_merge($data,$data2);	
					
			$save=$this->ProsesModel->insert_personal($data,'bantuan');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil ditambahkan. </div>');
		}else{
			$data2=array(
				'UpdatedDate'=>date("Y-m-d H:i:s"),
				'UpdatedBy'=>$username,						
			);	
			$data=array_merge($data,$data2);	
					
			$save=$this->ProsesModel->update_personal($data,$hid,'bantuan','hid');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil diupdate. </div>');
		}
		redirect('/master/bantuan');
	}
	public function add_kuis(){
		$hid=$this->input->post('hid');
		//var_dump($_POST);
		
		$data=array(
			'pertanyaan'=>$this->input->post('nama'),
			'kategori_id'=>$this->input->post('kategori'),
		);
		
		if (empty($hid)){
			$data2=array(
				'creation_date'=>date("Y-m-d H:i:s"),
				'created_by'=>$username,						
			);	
			$data=array_merge($data,$data2);	
					
			$save=$this->ProsesModel->insert_personal($data,'questions');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil ditambahkan. </div>');
		}else{
			$data2=array(
				'updated_date'=>date("Y-m-d H:i:s"),
				'updated_by'=>$username,						
			);	
			$data=array_merge($data,$data2);	
					
			$save=$this->ProsesModel->update_personal($data,$hid,'questions','hid');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil diupdate. </div>');
		}
		redirect(base_url().'master/kuis');
	}
	public function update_tugasp(){
		$hid=$this->input->post('hid');
		
		$data=array(
			'tugas'=>$this->input->post('tugas'),
			'pesan'=>$this->input->post('pesan'),
			'umur'=>$this->input->post('umur'),
			'kode'=>$this->input->post('kode'),
		);
		
		if (empty($hid)){
			
					
			$save=$this->ProsesModel->insert_personal($data,'tugas_kka');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil ditambahkan. </div>');
		}else{
			
					
			$save=$this->ProsesModel->update_personal($data,$hid,'tugas_kka','hid');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil diupdate. </div>');
		}
		redirect(base_url().'master/tugasp');
	}
	
	public function del_bantuan(){
		
		$data=$this->input->post('hid');
		$this->db->where_in('Hid', $data);
        $this->db->delete('bantuan');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dihapus. </div>');
		
	}
	public function del_periode(){
		
		$data=$this->input->post('hid');
		$this->db->where_in('hid', $data);
        $this->db->delete('periode');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dihapus. </div>');
		
	}
	public function del_users(){
		
		$data=$this->input->post('hid');
		$this->db->where_in('Id', $data);
        $this->db->delete('users');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dihapus. </div>');
		
	}
	public function del_admin(){
		
		$data=$this->input->post('hid');
		$this->db->where_in('md5(hid)', $data);
        $this->db->delete('admin');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dihapus. </div>');
		
	}
	public function del_kategori(){
		
		$data=$this->input->post('hid');
		$this->db->where_in('md5(hid)', $data);
        $this->db->delete('categories');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dihapus. </div>');
		
	}
	public function del_jwb(){
		
		$data=$this->input->post('hid');
		$this->db->where_in('hid', $data);
        $this->db->delete('answers');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dihapus. </div>');
		
	}
	public function del_tugasp(){
		
		$data=$this->input->post('hid');
		$this->db->where_in('md5(hid)', $data);
        $this->db->delete('tugas_kka');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dihapus. </div>');
		
	}
	public function periode(){
		
		$data['action']='periode';
		$data['judulpage']['title'] = 'Master Periode';
		$this->load->view('menus/Header',$data); 
		$this->load->view('master/MasterView',$data);
	}
	public function bantuan(){
		
		$data['action']='bantuan';
		$data['judulpage']['title'] = 'Master Bantuan';
		$this->load->view('menus/Header',$data); 
		$this->load->view('master/MasterView',$data);
	}
	public function jenjang(){
		
		$data['action']='jenjang';
		$data['judulpage']['title'] = 'Master Jenjang Jabatan';
		$this->load->view('menus/Header',$data); 
		$this->load->view('master/MasterView',$data);
	}
	public function kuis(){
		
		$data['action']='kuis';
		$data['judulpage']['title'] = 'Master Kuis';
		$this->load->view('admin/Header',$data); 
		$this->load->view('admin/MasterView',$data);
	}
	public function tugasp(){
		
		$data['action']='tugasp';
		$data['judulpage']['title'] = 'Tugas Perkembangan';
		$this->load->view('admin/Header',$data); 
		$this->load->view('admin/MasterView',$data);
	}
	public function users(){
		
		$data['action']='users';
		$data['judulpage']['title'] = 'Master User';
		$this->load->view('admin/Header',$data); 
		$this->load->view('admin/MasterView',$data);
	}
	public function admin(){
		
		$data['action']='admin';
		$data['judulpage']['title'] = 'Master Admin';
		$this->load->view('admin/Header',$data); 
		$this->load->view('admin/MasterView',$data);
	}
	
	
}
