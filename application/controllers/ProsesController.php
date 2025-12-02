<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProsesController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('form');
		$this->load->helper('url');
		$this->load->library(array('session', 'form_validation'));
		$this->load->model('ReferensiModel'); 
		$this->load->model('ProsesModel');
		$this->load->model('UserModel');
		
		$urlmenu=str_replace(base_url(),'','http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
		
		if( !$this->session->userdata('isLoggedIn') ) {
			redirect('/login/show_login');
		}else{
			// cek apakah admin
			if ($this->session->userdata('leveluser')!='1' && ($urlmenu=='master/kamus' || $urlmenu=='master/jenjang' || $urlmenu=='master/periode' || $urlmenu=='master/users')){
				redirect('/login/show_login');
			}
		}
		//$urlmenu=str_replace(base_url(),'','http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
		//$this->ReferensiModel->insert_logs('',$this->session->userdata('userName'),'',$urlmenu);

	}
	public function simpandupak(){
		//var_dump($_POST);
		/*
		foreach($_POST as $key => $value){
			if (strstr($key, 'nilai'))
			{
				$id = str_replace('nilai','',$key);
				echo $id.'<br>';
				$nilai=$this->input->post('nilai'.$id);
				if ($nilai=='') $nilai=0;
				$hid=$this->ReferensiModel->LoadSQL("SELECT hid judul FROM dupak WHERE pemohon_id='".$this->input->post('hid')."' AND kegiatan_id='".$id."'");
				if ($hid=='' && $nilai>0){
					$data=array(
						'pemohon_id'=>$this->input->post('hid'),
						'kegiatan_id'=>$rw->hid,
						'nilai_ak'=>$rw->jumlah_ak,
						'nilai_ak_final'=>$rw->jumlah_ak_akhir,
						'jml'=>$nilai,
						'total_ak'=>($nilai*$rw->jumlah_ak_akhir),
						'status'=>0,
						'sumber'=>'manual',
						'creationdate'=>date("Y-m-d H:i:s"),
						'createdby'=>$this->session->userdata('userName'),
						'isnilai'=>1
					);
					$this->ProsesModel->insert_personal($data,'dupak');
				}else{
					$data=array(
						'pemohon_id'=>$this->input->post('hid'),
						'kegiatan_id'=>$rw->hid,
						'nilai_ak'=>$rw->jumlah_ak,
						'nilai_ak_final'=>$rw->jumlah_ak_akhir,
						'jml'=>$nilai,
						'total_ak'=>($nilai*$rw->jumlah_ak_akhir),
						'status'=>0,
						'updateddate'=>date("Y-m-d H:i:s"),
						'updatedby'=>$this->session->userdata('userName'),
						'isnilai'=>1
					);
					$this->ProsesModel->update_personal($data,$hid,'dupak','hid');
				}
			}
		}
		exit();
		*/
		
		// looping dari kamus_kegiatan
		$sql="SELECT hid,jumlah_ak,jumlah_ak_akhir FROM kamus_kegiatan WHERE jumlah_ak>0";
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			
			if (strlen($this->input->post('nilai'.$rw->hid))>0){
				//echo $this->input->post('nilai'.$rw->hid).'<br>';
				
				$nilai=$this->input->post('nilai'.$rw->hid);
				if ($nilai=='') $nilai=0;
				if ($nilai>=0){				
					$hid=$this->ReferensiModel->LoadSQL("SELECT hid judul FROM dupak WHERE pemohon_id='".$this->input->post('hid')."' AND kegiatan_id='".$rw->hid."'");
					//echo $rw->hid.':'.$hid.'<br>';
					if ($hid=='' && $nilai>0){
						$data=array(
							'pemohon_id'=>$this->input->post('hid'),
							'kegiatan_id'=>$rw->hid,
							'nilai_ak'=>$rw->jumlah_ak,
							'nilai_ak_final'=>$rw->jumlah_ak_akhir,
							'jml'=>$nilai,
							'total_ak'=>($nilai*$rw->jumlah_ak_akhir),
							'status'=>0,
							'sumber'=>'manual',
							'creationdate'=>date("Y-m-d H:i:s"),
							'createdby'=>$this->session->userdata('userName'),
							'isnilai'=>1
						);
						$this->ProsesModel->insert_personal($data,'dupak');
					}else{
						$data=array(
							'pemohon_id'=>$this->input->post('hid'),
							'kegiatan_id'=>$rw->hid,
							'nilai_ak'=>$rw->jumlah_ak,
							'nilai_ak_final'=>$rw->jumlah_ak_akhir,
							'jml'=>$nilai,
							'total_ak'=>($nilai*$rw->jumlah_ak_akhir),
							'status'=>0,
							'updateddate'=>date("Y-m-d H:i:s"),
							'updatedby'=>$this->session->userdata('userName'),
							'isnilai'=>1
						);
						$this->ProsesModel->update_personal($data,$hid,'dupak','hid');
					}
				}
			
			}
			
		}
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil disimpan. </div>');
		redirect('proses/detildupak?hid='.md5(TOKEN_EDUPAK.$this->input->post('hid')).'&tab='.$this->input->post('tab'));
	}
	public function syncevisum(){
		
		
		// cari detil periode
		$sql="SELECT startdate,enddate FROM pemohon a JOIN periode b ON a.periode_hid=b.hid WHERE a.hid='".$this->input->post('hid')."'";
		$cn=$this->db->query($sql);
		$rw=$cn->row_array(0);
		
		$startdate=$rw['startdate'];
		$enddate=$rw['enddate'];
				
		$urlapi=URL_EVISUM."index.php/ApiController/nilaiDUPAK";
		$data = array("token_evisum" => TOKEN_EVISUM,"nip"=>$this->session->userdata('userName'),"start"=>$startdate,"end"=>$enddate);
		$post = json_encode($data);
		
		
			
			
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$urlapi);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
		'Content-Type: application/json',
		'Content-Length: ' . strlen($post))
		);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
		$result=curl_exec ($ch);

		curl_close ($ch);
		$json = json_decode($result, true);
		
		if ($json){
			foreach($json as $item) {
				// cek if exist
				$hid=$this->ReferensiModel->LoadSQL("SELECT hid judul FROM dupak WHERE pemohon_id='".$this->input->post('hid')."' AND kegiatan_id='".$item['taskid']."'");
				
				$data=array(
					'pemohon_id'=>$this->input->post('hid'),
					'kegiatan_id'=>$item['taskid'],
					'nilai_ak'=>$item['estimatecredit'],
					'jml'=>$item['jml'],
					'status'=>0,
					'sumber'=>'evisum'
				);
				if ($hid==''){
					$data=array_merge($data,array('creationdate'=>date("Y-m-d H:i:s"),'createdby'=>$this->session->userdata('userName')));
					$this->ProsesModel->insert_personal($data,'dupak');
				}else{
					$data=array_merge($data,array('updateddate'=>date("Y-m-d H:i:s"),'updatedby'=>$this->session->userdata('userName')));
					$this->ProsesModel->update_personal($data,$hid,'dupak','hid');
				}
				
				
			}
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Sync kegiatan dari EVISUM berhasil. </div>');
			
		}else{
			$this->session->set_flashdata('response','<div class="alert alert-danger m-t-40">Sync kegiatan dari EVISUM tidak berhasil. </div>');
		}
		
	}
	public function add_task(){
		
				
		$task=explode("|",$this->input->post('uraian'));		
		$hid=$this->ReferensiModel->LoadSQL("SELECT hid judul FROM dupak WHERE pemohon_id='".$this->input->post('phid')."' AND kegiatan_id='".$task[0]."'");		
		$data=array(
			'pemohon_id'=>$this->input->post('phid'),
			'kegiatan_id'=>$task[0],
			'nilai_ak'=>$task[1],
			'jml'=>$this->input->post('jml'),
			'status'=>0,
			'sumber'=>'manual',
			'isnilai'=>1
		);
		
		if ($hid==''){
			$data=array_merge($data,array('creationdate'=>date("Y-m-d H:i:s"),'createdby'=>$this->session->userdata('userName')));
			$this->ProsesModel->insert_personal($data,'dupak');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil ditambahkan. </div>');
		}else{
			$data=array_merge($data,array('updateddate'=>date("Y-m-d H:i:s"),'updatedby'=>$this->session->userdata('userName')));
			$this->ProsesModel->update_personal($data,$hid,'dupak','hid');
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil diupdate. </div>');
		}
		redirect('proses/detildupak?hid='.md5(TOKEN_EDUPAK.$this->input->post('phid')).'&tab=task2');
	}
	
	public function caritask(){
		$answer=array();
		
		$sql="SELECT hid,detil,jumlah_ak,output FROM kamus_kegiatan WHERE UPPER(unsur_kegiatan)='".$this->input->get('unsur')."' AND jenjang_jabatan='".$this->input->get('jenjang')."' AND jumlah_ak>0 AND detil LIKE '%".$this->input->get('q')."%'";
		//echo $sql;
		
		$cn2 = $this->db->query($sql);
		foreach ($cn2->result_array() as $rw2){
			$answer[] = array("id"=>$rw2['hid'].'|'.$rw2['jumlah_ak'], "text"=>$rw2['detil'].', Angka Kredit: '.$rw2['jumlah_ak']);
		}
		echo json_encode($answer);
	}
	public function modal(){
		$hid=$this->input->get('hid');
		$data['action']=$this->input->get('action');
		$data['hid']=$hid;
		$data['phid']=$this->input->get('phid');
		
		$this->load->view('proses/ModalProsesView',$data);
	}
	public function add_seleksi(){
		
		// nomor pak
		$periodhid=$this->input->post('hidperiod');
		
		$nomorpak=$this->ReferensiModel->LoadSQL("SELECT REPLACE((SELECT format_nomor FROM periode WHERE hid='$periodhid'),'{nomor}',LPAD(IFNULL((SELECT MAX(SUBSTRING(no_pak,1,5)) nomorpak FROM pemohon WHERE periode_hid='$periodhid'),0)+1,5,0)) judul FROM dual");
		
		//exit();
		//var_dump($_POST);
		$data=array(
			'status'=>$this->input->post('seleksi'),
			'notes'=>$this->input->post('ket'),
			'updateddate'=>date("Y-m-d H:i:s"),
			'updatedby'=>$this->session->userdata('userName')
		);
		
		if ($this->input->post('seleksi')==3){
			$data=array_merge($data,array('no_pak'=>$nomorpak));
		}
		
		$this->ProsesModel->update_personal($data,$this->input->post('phid'),'pemohon','hid');
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil diupdate. </div>');
		redirect('proses/seleksi');
	}
	public function daftarpak(){
		//var_dump($_POST);
		// cek if exist()
		$num=$this->ReferensiModel->LoadSQL("SELECT COUNT(*) judul FROM pemohon WHERE nip ='".$this->session->userdata('userName')."' AND periode_hid='".$this->input->post('hid')."'");
		if ($num<1){
			$sql="INSERT INTO pemohon (periode_hid,nip,namalengkap,karpeg,pangkatgol,tmtgol,tmtjab,tempatlahir,tgllahir,jeniskelamin,pendidikan,jabatan,unitkerja,kabkota,kdjab,status,creationdate,createdby)
					SELECT '".$this->input->post('hid')."' periode,Username,DisplayName,Karpeg,PangkatGol,TmtGol,TmtJab,TempatLahir,TglLahir,JenisKelamin,PendidikanAkhir,Jabatan,BiroName,KdKab,KdJab,'1' Status,NOW(),'".$this->session->userdata('userName')."'
					FROM users WHERE Username='".$this->session->userdata('userName')."'";
					echo $sql;
			$save=$this->db->query($sql);
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Pendaftaran PAK berhasil. </div>');
		}
	}
	
	public function del_dokumen(){
		//var_dump($_POST);
		// cek detil dupak
		$sql="SELECT * FROM dupak WHERE kegiatan_id='".$this->input->post('hid')."' AND pemohon_id='".$this->input->post('phid')."'";
		echo $sql;
		$cn=$this->db->query($sql);
		$rw=$cn->row();
		
		// unlink file
		unlink("assets/uploads/dokumen/".$rw->createdby."/".$rw->dokumen);
		
		$sql="UPDATE dupak SET dokumen=NULL,updateddate=NOW(),updatedby='".$this->session->userdata('userName')."' WHERE pemohon_id='".$this->input->post('phid')."' AND kegiatan_id='".$this->input->post('hid')."'";
		$save=$this->db->query($sql);
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Dokumen berhasil dihapus. </div>');  
	}
	public function del_dokumenpribadi(){
		//var_dump($_POST);
		// cek detil dupak
		$sql="SELECT * FROM pemohon WHERE hid='".$this->input->post('phid')."'";
		//echo $sql;
		$cn=$this->db->query($sql);
		$rw=$cn->row();
		
		$dokumen=$this->input->post('hid');
		// unlink file
		unlink("assets/uploads/dokumen/".$rw->nip."/".$rw->$dokumen);
		
		$sql="UPDATE pemohon SET $dokumen=NULL,updateddate=NOW(),updatedby='".$this->session->userdata('userName')."' WHERE hid='".$this->input->post('phid')."'";
		$save=$this->db->query($sql);
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Dokumen berhasil dihapus. </div>');  
	}	
	public function add_dokumen(){
		//var_dump($_POST);
		if (!empty($_FILES['inputFile']['name'])) {
			// create folder if doesn't exist
			$nip=$this->session->userdata('userName');
			
			$periodehid=$this->ReferensiModel->LoadSQL("SELECT periode_hid judul FROM pemohon a WHERE hid='".$this->input->post('phid')."'");
			
			if (!file_exists('assets/uploads/dokumen/'.$nip)) {
				mkdir('assets/uploads/dokumen/'.$nip, 0777, true);
			}
			if (!file_exists('assets/uploads/dokumen/'.$nip.'/'.$periodehid)) {
				mkdir('assets/uploads/dokumen/'.$nip.'/'.$periodehid, 0777, true);
			}
		
			$target_dir = 'assets/uploads/dokumen/'.$nip.'/'.$periodehid.'/';
			$file_name=$nip."_".basename(str_replace(" ","",$_FILES["inputFile"]["name"]));
			$target_file = $target_dir.$file_name;
		
			if (move_uploaded_file($_FILES["inputFile"]["tmp_name"], $target_file)) {
				
				// cek if exist
				$num=$this->ReferensiModel->LoadSQL("SELECT COUNT(*) judul FROM dokumen WHERE pemohon_hid='".$this->input->post('phid')."' AND dupak_hid='".$this->input->post('hid')."' AND dokumen_hid='".$this->input->post('dokid')."'");
				if ($num<1) $sql="INSERT INTO dokumen (pemohon_hid,dupak_hid,dokumen_hid,dokumen_name,file_name,creationdate,createdby) VALUES('".$this->input->post('phid')."','".$this->input->post('hid')."','".$this->input->post('dokid')."','".$this->input->post('dokname')."','$file_name',NOW(),'$nip')";
				else
				$sql="UPDATE dokumen SET file_name='$file_name',updateddate=NOW(),updatedby='$nip' WHERE pemohon_hid='".$this->input->post('phid')."' AND dupak_hid='".$this->input->post('hid')."' AND dokumen_hid='".$this->input->post('dokid')."'";
				$save=$this->db->query($sql);
				$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Dokumen berhasil diupload. </div>');  
			} else {
				$this->session->set_flashdata('response','<div class="alert alert-danger m-t-40">Dokumen gagal diupload. </div>'); 
			}
		}
		redirect('proses/detildokumen?hid='.md5(TOKEN_EDUPAK.$this->input->post('phid')).'&tab='.$this->input->post('tab'));
	}
	public function add_dokumenpribadi(){
		//var_dump($_POST);
		if (!empty($_FILES['inputFile']['name'])) {
			// create folder if doesn't exist
			$nip=$this->session->userdata('userName');
			
			if (!file_exists('assets/uploads/dokumen/'.$nip)) {
				mkdir('assets/uploads/dokumen/'.$nip, 0777, true);
			}
		
			$target_dir = 'assets/uploads/dokumen/'.$nip.'/';
			$file_name=$nip."_".basename(str_replace(" ","",$_FILES["inputFile"]["name"]));
			$target_file = $target_dir.$file_name;
		
			if (move_uploaded_file($_FILES["inputFile"]["tmp_name"], $target_file)) {
					
				$sql="UPDATE pemohon SET ".$this->input->post('hid')."='$file_name',updateddate=NOW(),updatedby='$nip' WHERE hid='".$this->input->post('phid')."'";
				$save=$this->db->query($sql);
				$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Dokumen berhasil diupload. </div>');  
			} else {
				$this->session->set_flashdata('response','<div class="alert alert-danger m-t-40">Dokumen gagal diupload. </div>'); 
			}
		}
		redirect('proses/detildokumen?hid='.md5(TOKEN_EDUPAK.$this->input->post('phid')).'&tab=');
	}
	public function kirimdupak(){
		//var_dump($_POST);
		
		$sql="SELECT a.*,CONCAT(DATE_FORMAT(startdate,'%d %b %Y'),' s.d ',DATE_FORMAT(enddate,'%d %b %Y')) periode,c.Jabatan jenjang,c.Kategori FROM pemohon a JOIN periode b ON a.periode_hid=b.hid
		JOIN jenjang c ON a.kdjab=c.KdJab WHERE a.hid='".$this->input->post('hid')."'";
		//echo $sql;
		$cn=$this->db->query($sql);
		$rw=$cn->row();
		
		
		$jenjang=$rw->jenjang;
		$phid=$rw->hid;
		$status=$rw->status;
		$kategori=$rw->Kategori;
	
		// cek kelengkapan dokumen
		$sql="SELECT COUNT(*) judul FROM dupak a JOIN   kamus_kegiatan b ON a.kegiatan_id=b.hid JOIN kamus_dupak c ON a.kegiatan_id=c.kegiatan_hid 
			WHERE pemohon_id='".$rw->hid."' AND jenjang_jabatan IN (SELECT jabatan FROM jenjang WHERE grade IN ((SELECT bawah FROM jenjang WHERE jabatan LIKE '%$jenjang%') , (SELECT atas FROM jenjang WHERE jabatan LIKE '%$jenjang%'))) AND total_ak >0";
		$task2=$this->ReferensiModel->LoadSQL($sql);
		
		// task1
		$sql="SELECT COUNT(*) judul FROM dupak a JOIN   kamus_kegiatan b ON a.kegiatan_id=b.hid JOIN kamus_dupak c ON a.kegiatan_id=c.kegiatan_hid
		WHERE pemohon_id='".$rw->hid."' AND jenjang_jabatan IN ('Semua Jenjang Jabatan' , '$jenjang') AND kategori = '$kategori' AND total_ak >0  ";
		
		$task1=$this->ReferensiModel->LoadSQL($sql);
		
		$totaldok=$task1+$task2;
		
			
		// dokumen sdh terupload
		$totalup=$this->ReferensiModel->LoadSQL("SELECT COUNT(*)judul FROM dokumen WHERE pemohon_hid='".$rw->hid."'");
		
		if ($totaldok==$totalup){
			echo 'sukses';
			$sql="UPDATE pemohon SET status='2',updateddate=NOW(),updatedby='".$this->session->userdata('userName')."' WHERE hid='".$this->input->post('hid')."' AND nip='".$this->session->userdata('userName')."'";
			$save=$this->db->query($sql);
			$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Data berhasil dikirim ke ADMIN SEKRETARIAT. </div>'); 
		}else{
			echo "Dokumen fisik yang diupload belum lengkap.\nDokumen Fisik terupload : ".($totalup*1)." dari ".$totaldok;
		}
	}
	public function add_penilai(){
		$sql="UPDATE pemohon SET penilai_id='".$this->input->post('penilai')."',status='4',updateddate=NOW(),updatedby='".$this->session->userdata('userName')."' WHERE hid IN(".$this->input->post('ids').")";
		//echo $sql;
		$save=$this->db->query($sql);
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Penilai berhasil disimpan. </div>'); 
	}
	public function add_dokumennilai(){
		//var_dump($_POST);
		$sql="UPDATE dokumen SET notes_approval='".$this->input->post('ket')."',status_approval='".$this->input->post('seleksi')."',updateddate=NOW(),updatedby='".$this->session->userdata('userName')."' WHERE dokumen_hid='".$this->input->post('hid')."' AND pemohon_hid='".$this->input->post('phid')."'";
		$save=$this->db->query($sql);
		
		// update nilai di dupak
		$sql="UPDATE dupak SET total_ak_penilai='".$this->input->post('nilai')."', penilaiandate=NOW(),penilaianby='".$this->session->userdata('userName')."' WHERE hid='".$this->input->post('dupakhid')."' AND pemohon_id='".$this->input->post('phid')."'";
		
		$save=$this->db->query($sql);
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Penilaian berhasil disimpan. </div>');
		redirect('proses/formpenilaian?hid='.md5(TOKEN_EDUPAK.$this->input->post('phid')).'&tab='.$this->input->post('tab'));
	}
	public function add_penilaian(){
		$sql="UPDATE dupak SET keterangan='".$this->input->post('ket')."',status='".$this->input->post('seleksi')."',penilaiandate=NOW(),penilaianby='".$this->session->userdata('userName')."' WHERE pemohon_id='".$this->input->post('phid')."' AND kegiatan_id='".$this->input->post('hid')."'";
		//echo $sql;
		$save=$this->db->query($sql);
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Penilaian berhasil disimpan. </div>');
		redirect('proses/formpenilaian?hid='.md5(TOKEN_EDUPAK.$this->input->post('phid')).'&tab='.$this->input->post('tab').'#scroll'.$this->input->post('hid'));
	}
	public function selesaipak(){
		$sql="UPDATE pemohon SET status='5',penilaiandate=NOW(),hasil='".$this->input->post('hasil')."' WHERE hid='".$this->input->post('hid')."' AND status='4'";
		$save=$this->db->query($sql);
		$this->session->set_flashdata('response','<div class="alert alert-success m-t-40">Penilaian berhasil diselesaikan. </div>'); 
	}
	public function cetakformpak(){
		
		$sql="SELECT a.*,DATE_FORMAT(tmtgol,'%d-%m-%Y') tmtgol,DATE_FORMAT(tmtjab,'%d-%m-%Y') tmtjab,
			DATE_FORMAT(tgllahir,'%d-%m-%Y') tgllahir,
			DATE_FORMAT(a.penilaiandate,'%Y-%m-%d')tglpak FROM pemohon a WHERE md5(CONCAT('".TOKEN_EDUPAK."',hid))='".$this->input->get('hid')."'";
		
		
		$sql="SELECT 
    a.*,DATE_FORMAT(tmtgol,'%d-%m-%Y') tmtgol,DATE_FORMAT(tmtjab,'%d-%m-%Y') tmtjab,
			DATE_FORMAT(tgllahir,'%d-%m-%Y') tgllahir,
			DATE_FORMAT(a.penilaiandate,'%Y-%m-%d')tglpak,
    TIMESTAMPDIFF(YEAR, tmtgol, penilaiandate) tahun,
    CEIL(((TIMESTAMPDIFF(MONTH,tmtgol,penilaiandate) / 12.0) - FLOOR(TIMESTAMPDIFF(MONTH,tmtgol,penilaiandate) / 12.0)) * 12) bulan,b.startdate tgl1,b.enddate tgl2,
    substring(pangkatgol,1,instr(pangkatgol,'(')-2) pangkat,REPLACE(substring(pangkatgol,instr(pangkatgol,'(')+1,15),')','') golongan,b.kota_pak,pejabat_pak,nippejabat_pak
FROM
    pemohon a JOIN periode b ON a.periode_hid=b.hid
WHERE md5(CONCAT('".TOKEN_EDUPAK."',a.hid))='".$this->input->get('hid')."'";
		$cn=$this->db->query($sql);
		$rw=$cn->row_array();
		
		$nip=$rw['nip'];
		
		// pemohon hid periode sebelumnya
		$sql="SELECT hid judul FROM pemohon WHERE nip='$nip' AND periode_hid=(SELECT hid FROM periode WHERE startdate < '".$rw['tgl1']."' ORDER BY startdate DESC LIMIT 1)";
		$hidlama=$this->ReferensiModel->LoadSQL($sql);
		
		// nilai array
		$jmllama=0;$jmlbaru=0;$jmltotal=0;
		$sql="SELECT unsur_kegiatan,ROUND(IFNULL(nilailama,0),3) nilailama,ROUND(IFNULL(nilaibaru,0),3) nilaibaru,ROUND(IFNULL(nilailama,0)+IFNULL(nilaibaru,0),3) total FROM(
SELECT DISTINCT unsur_kegiatan,
(SELECT SUM(total_ak_penilai) nilai FROM dupak a JOIN kamus_kegiatan b ON a.kegiatan_id=b.hid WHERE pemohon_id='$hidlama' AND b.unsur_kegiatan=aa.unsur_kegiatan) nilailama,
(SELECT SUM(total_ak_penilai) nilai FROM dupak a JOIN kamus_kegiatan b ON a.kegiatan_id=b.hid WHERE pemohon_id='".$rw['hid']."' AND b.unsur_kegiatan=aa.unsur_kegiatan) nilaibaru
 FROM kamus_kegiatan aa WHERE jumlah_ak>0 ) x";
		
		$cn2=$this->db->query($sql);
		foreach ($cn2->result_array() as $rw2){
			$lama[$rw2['unsur_kegiatan']]=$rw2['nilailama'];
			$baru[$rw2['unsur_kegiatan']]=$rw2['nilaibaru'];
			$total[$rw2['unsur_kegiatan']]=$rw2['total'];
			$jmllama+=$rw2['nilailama'];
			$jmlbaru+=$rw2['nilaibaru'];
			$jmltotal+=$rw2['total'];
		}
		
		require_once 'assets/plugins/phpdocx/classes/CreateDocx.php';
		require_once 'assets/plugins/phpqrcode/qrlib.php'; 
		
		
		$codeContents = 'NIP: '.$rw['nip'].', Nama: '.$rw['namalengkap'].' No PAK: '.$rw['no_pak'].', Jabatan: '.strtoupper($rw['jabatan']).', Nilai PAK: '.$this->ProsesModel->NilaiTotalPAKFinal($rw['hid']).', Dapat dipertimbangkan untuk: '.$rw['hasil'];
									
				// we need to generate filename somehow, 
				// with md5 or with database ID used to obtains $codeContents...
				$fileName = "nilaipak_".$rw['nip'].'.jpg';
									
				$niplama=$nip;
									
				if (!file_exists('assets/uploads/qrcode/'.$niplama)) {
					mkdir('assets/uploads/qrcode/'.$niplama, 0777, true);
				}
					
		$pngAbsoluteFilePath = "assets/uploads/qrcode/".$niplama."/".$fileName;
									
									
		// generating
		QRcode::png($codeContents, $pngAbsoluteFilePath);
				
		//exit();
		
		
		// this object can be serialized (in memory, database, file system...) to be reused later
		$docxStructure = new DOCXStructure();
		// parse the DOCX
		$docxStructure->parseDocx('assets/templates/PAK_PKB.docx');
		
		// use a DOCXStructure object instead of a physical file
		$docx = new CreateDocxFromTemplate($docxStructure);
		
		// do whatever you need with the template
		CreateDocx::$streamMode = true;

		$image = new WordFragment($docx, 'document');
		$image->addImage(array('src' => $pngAbsoluteFilePath, 'scaling' => 60));
		$docx->replaceVariableByWordFragment(array('qrcode' => $image), array('type' => 'block'));
		
		
		$var[]='nosk';
		$var[]='awal';
		$var[]='akhir';
		$var[]='nama_lengkap';
		$var[]='nip';
		$var[]='karpeg';
		$var[]='gol';
		$var[]='pangkat';
		$var[]='tmt';
		$var[]='tempatlahir';
		$var[]='tgl_lahir';
		$var[]='jenis_kelamin';
		$var[]='pendidikan';
		$var[]='jabatan';
		$var[]='tmt_jabatan';
		$var[]='mk_gol_lama';
		$var[]='mk_gol_baru';
		$var[]='unit_kerja';
		$var[]='a_lama';
		$var[]='b_lama';
		$var[]='c_lama';
		$var[]='d_lama';
		$var[]='e_lama';
		$var[]='f_lama';
		$var[]='a_baru';
		$var[]='b_baru';
		$var[]='c_baru';
		$var[]='d_baru';
		$var[]='e_baru';
		$var[]='f_baru';
		$var[]='a_jml';
		$var[]='b_jml';
		$var[]='c_jml';
		$var[]='d_jml';
		$var[]='e_jml';
		$var[]='f_jml';
		$var[]='total_lama';
		$var[]='total_baru';
		$var[]='total_jml';
		$var[]='pen_baru';
		$var[]='pen_lama';
		$var[]='pen_jml';
		$var[]='total_1';
		$var[]='total_2';
		$var[]='total_jml_all';
		$var[]='kota_penetapan';
		$var[]='tgl_penetapan';
		$var[]='nama_pejabat';
		$var[]='nip_pejabat';
		$var[]='dapat_dipertimbangkan';

		$var[]='p_lama';
		$var[]='p_baru';
		$var[]='p_jml';

		$anilai[]=$rw['no_pak'];
		$anilai[]=$this->ReferensiModel->ConvertFromYMD($rw['tgl1']," ",1);
		$anilai[]=$this->ReferensiModel->ConvertFromYMD($rw['tgl2']," ",1);
		$anilai[]=$rw['namalengkap'];
		$anilai[]=$rw['nip'];
		$anilai[]=$rw['karpeg'];
		$anilai[]=$rw['golongan'];
		$anilai[]=$rw['pangkat'];
		$anilai[]=$rw['tmtgol'];
		$anilai[]=$rw['tempatlahir'];
		$anilai[]=$this->ReferensiModel->ConvertFromYMD($rw['tgllahir']," ",1);
		$anilai[]=$rw['jeniskelamin'];
		$anilai[]=$rw['pendidikan'];
		$anilai[]=$rw['jabatan'];
		$anilai[]=$rw['tmtjab'];
		$anilai[]=$rw['mkgollama_thn'].' Tahun, '.$rw['mkgollama_bln'].' Bulan';

		/*
		if (($rwd['mkgollama_bln']+$rwd['bulan'])==12){
		$bulanbaru=0;
		$tahunbaru=$rwd['mkgollama_thn']+$rwd['tahun']+1;
		}elseif(($rwd['mkgollama_bln']+$rwd['bulan'])>12){
		$bulanbaru=($rwd['mkgollama_bln']+$rwd['bulan'])-12;
		$tahunbaru=$rwd['mkgollama_thn']+$rwd['tahun']+1;
		}else {
		$bulanbaru=$rwd['mkgollama_bln']+$rwd['bulan'];
		$tahunbaru=$rwd['mkgollama_thn']+$rwd['tahun'];
		}
		*/
		$bulanbaru=$rw['bulan'];
		$tahunbaru=$rw['tahun'];
		$anilai[]=$tahunbaru.' Tahun, '.$bulanbaru.' Bulan';
		$anilai[]=$rw['unitkerja'];
		
		$anilai[]=$lama['Pendidikan dan Pelatihan'];
		$anilai[]=$lama['Penyuluhan'];
		$anilai[]=$lama['Pelayanan'];
		$anilai[]=$lama['Penggerakan'];
		$anilai[]=$lama['Pengembangan'];
		$anilai[]=$lama['Pengembangan Profesi'];
		$anilai[]=$baru['Pendidikan dan Pelatihan'];
		$anilai[]=$baru['Penyuluhan'];
		$anilai[]=$baru['Pelayanan'];
		$anilai[]=$baru['Penggerakan'];
		$anilai[]=$baru['Pengembangan'];
		$anilai[]=$baru['Pengembangan Profesi'];
		$anilai[]=$total['Pendidikan dan Pelatihan'];
		$anilai[]=$total['Penyuluhan'];
		$anilai[]=$total['Pelayanan'];
		$anilai[]=$total['Penggerakan'];
		$anilai[]=$total['Pengembangan'];
		$anilai[]=$total['Pengembangan Profesi'];
		$anilai[]=$jmllama-$lama['Penunjang Tugas'];
		$anilai[]=$jmlbaru-$baru['Penunjang Tugas'];
		$anilai[]=$jmltotal-$total['Penunjang Tugas'];
		$anilai[]=$lama['Penunjang Tugas'];
		$anilai[]=$baru['Penunjang Tugas'];
		$anilai[]=$total['Penunjang Tugas'];
		$anilai[]=$jmllama;
		$anilai[]=$jmlbaru;
		$anilai[]=$jmltotal;
		$anilai[]=$rw['kota_pak'];
		$anilai[]=$this->ReferensiModel->ConvertFromYMD($rw['tglpak']," ",1);
		$anilai[]=$rw['pejabat_pak'];
		$anilai[]=$rw['nippejabat_pak'];
		$anilai[]=$rw['hasil'];
				
		for ($i=0;$i<count($var);$i++) $docx->replaceVariableByText(array($var[$i] => $anilai[$i]),$options);
				
		$docx->createDocx('PAK_PKB_'.$nip);

	}
	public function cetakbap(){
		
		$wdt=210;$hgt=330;
		$mleft=10;
		$mright=10;
		$mtop=10;
		$mbottom=10;
		$view="P";
		
		include('assets/plugins/phpqrcode/qrlib.php'); 
		require_once FCPATH.'/vendor/autoload.php';
		//$mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'utf-8', [$wdt,$hgt]]);
		//$this->load->library('mpdf');		
		//$mpdf=new mpdf('utf-8', array($wdt,$hgt),10,"arial",$mleft,$mright,$mtop,$mbottom);
		//$mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'utf-8', [190, 236]]);
		$mpdf = new \Mpdf\Mpdf(['default_font_size' => 10,'default_font' => '','mode' => 'utf-8',[$wdt,$hgt]]);
		//$mpdf = new \Mpdf\Mpdf(['orientation' => $view,'font-family' => 'arial','font-size' => 10,'mgl'=>$mleft,'mgr'=>$mright,'mgt'=>$mtop,'mgb'=>$mbottom]);
		$mpdf->AddPageByArray(array(
				'orientation' => $view,
				'mgl' => $mleft,
				'mgr' => $mright,
				'mgt' => $mtop,
				'mgb' => $mbottom
			));
		
		$sql="SELECT a.*,DATE_FORMAT(tmtgol,'%d-%m-%Y') tmtgol,DATE_FORMAT(tmtjab,'%d-%m-%Y') tmtjab,DATE_FORMAT(tgllahir,'%d-%m-%Y') tgllahir FROM pemohon a WHERE md5(CONCAT('".TOKEN_EDUPAK."',hid))='".$this->input->get('hid')."'";
		$cn=$this->db->query($sql);
		$rw=$cn->row_array();
		
		$nip=$rw['nip'];
		
		$html='<table width="100%" border="0" cellspacing="0" cellpadding="4">
		  <tr>
			<td height="71" align="center" style="font-size:15px">
			<img src="'.base_url().'assets/images/logo.png" width="100" /><br><br>
			<b>BERITA ACARA HASIL<br>PENILAIAN ANGKA KREDIT<br>NOMOR : '.$rw['no_pak'].'</b><br><br></td>
		  </tr>
		 <tr>
			<td align="center">Pada hari ini, ........ tanggal ......, yang bertanda tangan di bawah ini, sesuai dengan surat keputusan
Kepala Badan Kependudukan dan Keluarga Berencana Nasional Nomor ....................., tanggal
........................ tentang pengangkatan Tim Penilai Pusat/Perwakilan telah melakukan penilaian
pelaksanaan kegiatan dalam rangka menetapkan angka kredit , terhadap :</td>
		 </tr>
		 <tr><td>
		 <table border="1" style="border-collapse:collapse" width="100%" cellpadding="10">
		 <tr><td colspan="2" height="50" align="center">KETERANGAN PERORANGAN</td></tr>
		 <tr><td width="50%" height="25">1. Nama</td><td>'.$rw['namalengkap'].'</td></tr>
		 <tr><td width="50%" height="25">2. NIP</td><td>'.$rw['nip'].'</td></tr>
		 <tr><td width="50%" height="25">3. Nomor Seri KARPEG</td><td>'.$rw['karpeg'].'</td></tr>
		 <tr><td width="50%" height="25">4. Pangkat/Golongan ruang, tmt</td><td>'.$rw['pangkatgol'].', '.$rw['tmtgol'].'</td></tr>
		 <tr><td width="50%" height="25">5. Tempat dan tanggal lahir</td><td>'.$rw['tempatlahir'].', '.$rw['tgllahir'].'</td></tr>
		 <tr><td width="50%" height="25">6. Jenis Kelamin</td><td>'.$rw['jeniskelamin'].'</td></tr>
		 <tr><td width="50%" height="25">7. Pendidikan Tertinggi</td><td>'.$rw['pendidikan'].'</td></tr>
		 <tr><td width="50%" height="25">8. Jabatan Fungsional Penyuluh KB, tmt</td><td>'.$rw['jabatan'].', '.$rw['tmtjab'].'</td></tr>
		 <tr><td width="50%" height="25">9. Unit Kerja</td><td>'.$rw['unitkerja'].'</td></tr>
		 </table><br>Hasil penilaian angka kredit tercantum dalam lampiran Berita Acara ini.<br>
*) Coret yang tidak perlu
		 </td></tr>
		 <tr><td>
		  <table border="0" width="100%">
		  <tr><td width="33%" height="100" align="center">Anggota Tim Penilai,</td><td width="33%"></td><td width="33%" align="center">Anggota Tim Penilai,</td></tr>
		  <tr><td width="33%" align="center">-------------------------------</td><td width="33%"></td><td width="33%" align="center">-------------------------------</td></tr>
		  <tr><td width="33%" height="100" align="center"></td><td width="33%" align="center">Ketua Tim Penilai,</td><td width="33%" align="center"></td></tr>
		  <tr><td width="33%" align="center"></td><td width="33%" align="center">-------------------------------</td><td width="33%" align="center"></td></tr>
		  </table>
		 </td></tr>
		</table>';
		
		$mpdf->curlAllowUnsafeSslRequests = true;
		$mpdf->WriteHTML($html);
		$file='BAP_'.$nip.'.pdf';
		$mpdf->Output($file,'I');
		
	}
	public function cetakpak(){
		
		$wdt=210;$hgt=330;
		$mleft=10;
		$mright=10;
		$mtop=10;
		$mbottom=10;
		$view="P";
		
		include('assets/plugins/phpqrcode/qrlib.php'); 
		require_once FCPATH.'/vendor/autoload.php';
		//$mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'utf-8', [$wdt,$hgt]]);
		//$this->load->library('mpdf');		
		//$mpdf=new mpdf('utf-8', array($wdt,$hgt),10,"arial",$mleft,$mright,$mtop,$mbottom);
		//$mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'utf-8', [190, 236]]);
		$mpdf = new \Mpdf\Mpdf(['default_font_size' => 8,'default_font' => '','mode' => 'utf-8',[$wdt,$hgt]]);
		//$mpdf = new \Mpdf\Mpdf(['orientation' => $view,'font-family' => 'arial','font-size' => 10,'mgl'=>$mleft,'mgr'=>$mright,'mgt'=>$mtop,'mgb'=>$mbottom]);
		$mpdf->AddPageByArray(array(
				'orientation' => $view,
				'mgl' => $mleft,
				'mgr' => $mright,
				'mgt' => $mtop,
				'mgb' => $mbottom
			));
		
		$sql="SELECT a.*,DATE_FORMAT(tmtgol,'%d-%m-%Y') tmtgol,DATE_FORMAT(tmtjab,'%d-%m-%Y') tmtjab,DATE_FORMAT(tgllahir,'%d-%m-%Y') tgllahir,
		CONCAT(DATE_FORMAT(startdate,'%b'),' s.d ',DATE_FORMAT(enddate,'%b Tahun %Y')) periode,c.Jabatan jenjang,c.Kategori
		FROM pemohon a JOIN periode b ON a.periode_hid=b.hid
		JOIN jenjang c ON a.kdjab=c.KdJab
		WHERE md5(CONCAT('".TOKEN_EDUPAK."',a.hid))='".$this->input->get('hid')."'";
		
		//echo $sql;exit();
		$cn=$this->db->query($sql);
		$rw=$cn->row_array();
		
		$jenjang=$rw['jenjang'];
		$phid=$rw['hid'];
		$status=$rw['status'];
		$kategori=$rw['Kategori'];
		
		// validasi kategori
	
		$html='<table width="100%" border="0" cellspacing="0" cellpadding="4">
		  <tr>
			<td height="71" align="center" style="font-size:12px" colspan="2">
			<img src="'.base_url().'assets/images/logo.png" width="100" /><br><br>
			<b>DAFTAR USULAN PENILAIAN DAN PENETAPAN ANGKA KREDIT</b><br>JABATAN FUNGSIONAL '.strtoupper($rw['jabatan']).'<br>Nomor : '.$this->ReferensiModel->NomorDUPAK($rw['hid']).'</td>
		  </tr>
		  <tr>
			<td width="54%">INSTANSI : BKKBN</td>
			<td width="46%">MASA PENILAIAN<br>'.$rw['periode'].'</td>
		  </tr>
		 <tr>
		</table>';
	
		 
		 $html.='<table border="1" style="border-collapse:collapse" width="100%" cellpadding="5">
		 <tr><td align="center">NO</td><td colspan="2" height="50" align="center">KETERANGAN PERORANGAN</td></tr>
		 <tr><td width="5%" align="center">1.</td><td width="45%" >Nama</td><td  width="45%">'.$rw['namalengkap'].'</td></tr>
		 <tr><td width="5%" align="center">2.</td><td width="45%" >NIP</td><td>'.$rw['nip'].'</td></tr>
		 <tr><td width="5%" align="center">3.</td><td width="45%" >Nomor Seri Kartu Pegawai</td><td>'.$rw['karpeg'].'</td></tr>
		 <tr><td width="5%" align="center">4.</td><td width="45%" >Tempat dan tanggal lahir</td><td>'.$rw['tempatlahir'].', '.$rw['tgllahir'].'</td></tr>
		 <tr><td width="5%" align="center">5.</td><td width="45%" >Jenis Kelamin</td><td>'.$rw['jeniskelamin'].'</td></tr>
		 <tr><td width="5%" align="center">6.</td><td width="45%" >Pendidikan yang di perhitungkan angka kreditnya</td><td>'.$rw['pendidikan'].'</td></tr>
		 <tr><td width="5%" align="center">7.</td><td width="45%" >Jabatan Fungsional Penyuluh KB, tmt</td><td>'.$rw['jabatan'].', '.$rw['tmtjab'].'</td></tr>
		 <tr><td width="5%" align="center">8.</td><td width="45%" >Masa Kerja Golongan Lama</td><td></td></tr>
		 <tr><td width="5%" align="center">9.</td><td width="45%" >Masa Kerja Golongan Baru</td><td></td></tr>
		 <tr><td width="5%" align="center">10.</td><td width="45%" >Unit Kerja</td><td>'.$rw['unitkerja'].'</td></tr>
		 </table><br>';
		 // detil penilaian
		 $html.='<table border="1" style="border-collapse:collapse" width="100%" cellpadding="2">';
		 $html.='<tr><td rowspan="4" width="5%" align="center">NO</td><td colspan="10" align="center">UNSUR YANG DINILAI</td></tr>';
		 $html.='<tr><td rowspan="3" width="45%" colspan="4" align="center">UNSUR, SUB UNSUR DAN BUTIR KEGIATAN</td><td colspan="6" width="45%" align="center">ANGKA KREDIT MENURUT</td></tr>';
		 $html.='<tr><td align="center" colspan="3">INSTANSI PENGUSUL</td><td align="center" colspan="3">TIM PENILAI</td></tr>';
		 $html.='<tr><td align="center">LAMA</td><td align="center">BARU</td><td align="center">JUMLAH</td><td align="center">LAMA</td><td align="center">BARU</td><td align="center">JUMLAH</td></tr>';
		 $html.='<tr><td align="center">1</td><td colspan="4" align="center">2</td><td align="center">3</td><td align="center">4</td><td align="center">5</td><td align="center">6</td><td align="center">7</td><td align="center">8</td></tr>';
		 
		 // cari data tersimpan
		$sql="SELECT kegiatan_id,nilai_ak,jml,ROUND(nilai_ak*jml,3) ttl,dokumen,keterangan,ROUND(total_ak_penilai,3) ttlakhir FROM dupak WHERE pemohon_id='".$rw['hid']."'";
									
		$cn2 = $this->db->query($sql);
		foreach ($cn2->result() as $rw2){
			$jmlak[$rw2->kegiatan_id]=$rw2->jml;
			$ttlak[$rw2->kegiatan_id]=$rw2->ttl;
			$dokumen[$rw2->kegiatan_id]=$rw2->dokumen;
			$keterangan[$rw2->kegiatan_id]=$rw2->keterangan;
			$ttlakakhir[$rw2->kegiatan_id]=$rw2->ttlakhir;
		}
		$arom=array("I","II","III","IV","V","VI","VII","VIII");
		$abjad=array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P");
		$n=0;$m=0;$l=0;$r=0;$total=0;$totalakhir=0;
		 
	
		 $sql="SELECT unsur_kegiatan,ttl,(cnt+1) cnt FROM (SELECT
					unsur_kegiatan,
					COUNT(*) ttl,
					COUNT(DISTINCT uraian_kegiatan)-IFNULL((SELECT COUNT(*) jml FROM kamus_kegiatan WHERE jumlah_ak > 0
					AND jenjang_jabatan IN ('Semua Jenjang Jabatan' , '$jenjang')
					AND unsur_kegiatan=a.unsur_kegiatan AND uraian_kegiatan=jenis AND jenis=detil),0) cnt
					FROM
					kamus_kegiatan a
					WHERE
					jumlah_ak > 0
					AND jenjang_jabatan IN ('Semua Jenjang Jabatan' , '$jenjang')  AND kategori = '$kategori' 
					GROUP BY unsur_kegiatan
					ORDER BY FIELD(unsur_kegiatan,
					'Pendidikan dan Pelatihan',
					'Penyuluhan',
					'Pelayanan',
					'Penggerakan',
					'Pengembangan')) a";
		 
		 $cn = $this->db->query($sql);
		 foreach ($cn->result() as $rw){
				$n++;
				$html.='<tr>';
				$html.='<td rowspan="'.($rw->ttl+$rw->cnt).'" align="center" width="5%">'.$n.'</td>';
				$html.='<td rowspan="'.($rw->ttl+$rw->cnt).'" width="10%">'.strtoupper($rw->unsur_kegiatan).'</td>';
				
				
				$sql="SELECT * FROM (SELECT jenis,COUNT(*) ttl,MAX(nomor) nomor,MAX(hid) hid FROM  kamus_kegiatan WHERE jumlah_ak >0 
																	AND jenjang_jabatan IN('Semua Jenjang Jabatan','$jenjang') AND unsur_kegiatan='".$rw->unsur_kegiatan."'
																	AND kategori = '$kategori' 
																	GROUP BY jenis ) a ORDER BY nomor";
				//echo $sql;
				$cn2 = $this->db->query($sql);
				foreach ($cn2->result() as $rw2){
					$m++;
					// looping 3rd level ttl>1
					if ($rw2->ttl>1){
						$sql="SELECT * FROM kamus_kegiatan WHERE jumlah_ak >0 AND jenjang_jabatan IN('Semua Jenjang Jabatan','$jenjang') AND jenis='".$rw2->jenis."' AND kategori = '$kategori'  ORDER BY nomor";
																		//echo $sql;
						$cn3 = $this->db->query($sql);
						foreach ($cn3->result() as $rw3){																			
							$l++;
							$r++;
							if ($r==1){
								if ($m==1){
									$html.='<td rowspan="'.($rw2->ttl+1).'" align="center" width="5%">'.$m.'</td>';
									$html.='<td colspan="8">'.$rw2->jenis.'</td>';
									$html.='</tr>';
								}else{
									$html.='<tr>';
									$html.='<td rowspan="'.($rw2->ttl+1).'" align="center" width="5%">'.$m.'</td>';
									$html.='<td colspan="8">'.$rw2->jenis.'</td>';
									$html.='</tr>';
								}
								$html.='<tr>';
								$html.='<td align="center" width="5%">'.$l.'</td>';
								$html.='<td>'.$rw3->detil.'</td>';
								if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
								$html.='<td></td>';
								$html.='<td align="center">'.$ttl.'</td>';
								$html.='<td align="center">'.$ttl.'</td>';
								
								
								$html.='<td></td>';
								if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td></td>';
								if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td></td>';
								$html.='</tr>';
								if (!empty($ttlakakhir[$rw3->hid])) $ttlakhir=$ttlakakhir[$rw3->hid]; else $ttlakhir=0;
								$total+=($ttl);
								$totalakhir+=($ttlakhir);
							}else{
								
								$html.='<tr>';
								$html.='<td align="center" width="5%">'.$l.'</td>';
								$html.='<td>'.$rw3->detil.'</td>';
								$html.='<td></td>';
								if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
								$html.='<td align="center">'.$ttl.'</td>';								
								$html.='<td align="center">'.$ttl.'</td>';						
								
								$html.='<td></td>';
								if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td></td>';
								if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td></td>';
								$html.='</tr>';
								if (!empty($ttlakakhir[$rw3->hid])) $ttlakhir=$ttlakakhir[$rw3->hid]; else $ttlakhir=0;
								$total+=($ttl);
								$totalakhir+=($ttlakhir);
								
							}
						}
						$r=0;
					}else{
						$sql="SELECT * FROM kamus_kegiatan WHERE jumlah_ak >0 AND jenjang_jabatan IN('Semua Jenjang Jabatan','$jenjang') AND jenis='".$rw2->jenis."' AND kategori = '$kategori'  ORDER BY nomor";
						$cn3 = $this->db->query($sql);
						foreach ($cn3->result() as $rw3){
							$l++;
							$r++;
							$html.='<tr>';
							$html.='<td align="center">'.$m.'</td>';
							if ($rw3->detil==$rw3->jenis) $html.='<td colspan="2">'.$rw3->detil.'</td>';
								else $html.='<td colspan="2">'.$rw3->jenis.' '.$rw3->detil.'</td>';
							if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
							$html.='<td></td>';
							$html.='<td align="center">'.$ttl.'</td>';
							$html.='<td align="center">'.$ttl.'</td>';
							$html.='<td></td>';
							if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td></td>';
							if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td></td>';
							$html.='</tr>';
							if (!empty($ttlakakhir[$rw3->hid])) $ttlakhir=$ttlakakhir[$rw3->hid]; else $ttlakhir=0;
							$total+=($ttl);
							$totalakhir+=($ttlakhir);
						}
					}
					$l=0;$r=0;
				}
				$m=0;
				// total per unsur
				$html.='<tr><th colspan="5" style="text-align:center">TOTAL '.strtoupper($rw->unsur_kegiatan).'</th><th></th><th>'.$total.'</th><th>'.$total.'</th><th></th><th>'.$totalakhir.'</th><th>'.$totalakhir.'</th></tr>';
				$total=0;
		}
		
		
		$k=0;$total=0;$totalakhir=0;$j=0;
		$sql="SELECT unsur_kegiatan,uraian_kegiatan,COUNT(*) ttl FROM (	SELECT unsur_kegiatan,uraian_kegiatan,jenis,detil,jumlah_ak,output FROM kamus_kegiatan WHERE unsur_kegiatan='Pengembangan Profesi') a GROUP BY uraian_kegiatan,unsur_kegiatan";
		 $cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$n++;
			$r++;
			$sql="SELECT SUM(ttl) judul FROM(
																SELECT uraian_kegiatan,SUM(ttl)+1 ttl FROM (
																SELECT uraian_kegiatan,CASE WHEN ttl>1 THEN ttl+1 ELSE ttl END ttl FROM(
																SELECT uraian_kegiatan,jenis,COUNT(*) ttl FROM kamus_kegiatan WHERE unsur_kegiatan='".$rw->unsur_kegiatan."' GROUP BY uraian_kegiatan,jenis
																) a ) b GROUP BY uraian_kegiatan) c";
			$rowspan=$this->ReferensiModel->LoadSQL($sql);
														
			if ($r==1){
				$html.='<tr>';
				$html.='<td rowspan="'.$rowspan.'" align="center">'.$n.'</td>';
				$html.='<td rowspan="'.$rowspan.'">'.strtoupper($rw->unsur_kegiatan).'</td>';
				$html.='<td colspan="9">'.$rw->uraian_kegiatan.'</td>';
				$html.='</tr>';
			}else{
				$html.='<tr>';
				$html.='<td colspan="9">'.$rw->uraian_kegiatan.'</td>';
				$html.='</td>';
			}
			$sql="SELECT * FROM (SELECT jenis,COUNT(*) ttl,MAX(nomor) nomor,MAX(hid) hid FROM  kamus_kegiatan WHERE jumlah_ak >0 
				AND unsur_kegiatan='".$rw->unsur_kegiatan."' AND uraian_kegiatan='".$rw->uraian_kegiatan."' GROUP BY jenis ) a ORDER BY nomor";
															//echo $sql;
			$cn2 = $this->db->query($sql);
			foreach ($cn2->result() as $rw2){
				if ($rw2->ttl>1){
					$m++;
					$html.='<tr>';
					$html.='<td rowspan="'.($rw2->ttl+1).'" align="center">'.$m.'</td>';
					$html.='<td colspan="8">'.$rw2->jenis.'</td>';
					$html.='</tr>';
					$sql="SELECT * FROM kamus_kegiatan WHERE jenis='".$rw2->jenis."' ORDER BY nomor";
																		//echo $sql;
					$cn3 = $this->db->query($sql);
					foreach ($cn3->result() as $rw3){
						$k++;
						if ($k==1){
							$html.='<tr>';
							$html.='<td colspan="2">'.$rw3->detil.'</td>';
							$html.='<td></td>';
							if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
							$html.='<td align="center">'.$ttl.'</td>';
							$html.='<td align="center">'.$ttl.'</td>';
							$html.='<td></td>';
							if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';						
							if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';
							$html.='</tr>';
							if (!empty($ttlakakhir[$rw2->hid])) $ttlakhir=$ttlakakhir[$rw2->hid]; else $ttlakhir=0;
							$total+=($ttl);
							$totalakhir+=($ttlakhir);
						}else{																					
							$html.='<tr>';
							$html.='<td colspan="2">'.$rw3->detil.'</td>';
							$html.='<td></td>';
							if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
							$html.='<td align="center">'.$ttl.'</td>';
							$html.='<td align="center">'.$ttl.'</td>';
							$html.='<td></td>';
							if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';						
							if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';
							$html.='</tr>';
							if (!empty($ttlakakhir[$rw2->hid])) $ttlakhir=$ttlakakhir[$rw2->hid]; else $ttlakhir=0;
							$total+=($ttl);
							$totalakhir+=($ttlakhir);
						}
					}
				}else{
					$sql="SELECT * FROM kamus_kegiatan WHERE jenis='".$rw2->jenis."' ORDER BY nomor";
					//echo $sql;
					$cn3 = $this->db->query($sql);
					foreach ($cn3->result() as $rw3){
						$m++;
						$html.='<tr>';
						$html.='<td align="center">'.$m.'</td>';
						$html.='<td colspan="2">'.$rw3->detil.'</td>';
						$html.='<td></td>';						
						if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
						$html.='<td align="center">'.$ttl.'</td>';
						$html.='<td align="center">'.$ttl.'</td>';
						$html.='<td></td>';
						if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';						
						if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';
						$html.='</tr>';
						if (!empty($ttlakakhir[$rw2->hid])) $ttlakhir=$ttlakakhir[$rw2->hid]; else $ttlakhir=0;
						$total+=($ttl);
						$totalakhir+=($ttlakhir);
					}
																	
				}
			}
			$m=0;													
		}
		// total per unsur
		$html.='<tr><th colspan="5" style="text-align:center">TOTAL '.strtoupper($rw->unsur_kegiatan).'</th><th></th><th>'.$total.'</th><th>'.$total.'</th><th></th><th>'.$totalakhir.'</th><th>'.$totalakhir.'</th></tr>';
		$total=0;
		
		
		// penunjang tugas
														$k=0;$r=0;$total=0;$totalakhir=0;
														$sql="SELECT unsur_kegiatan,uraian_kegiatan,COUNT(*) ttl FROM (
																	SELECT unsur_kegiatan,uraian_kegiatan,jenis,detil,jumlah_ak,output FROM kamus_kegiatan WHERE unsur_kegiatan='Penunjang Tugas'
																	) a GROUP BY uraian_kegiatan,unsur_kegiatan";
														$cn = $this->db->query($sql);
														foreach ($cn->result() as $rw){
															$n++;
															$r++;
															$sql="SELECT SUM(ttl) judul FROM(
																SELECT uraian_kegiatan,SUM(ttl)+1 ttl FROM (
																SELECT uraian_kegiatan,CASE WHEN ttl>1 THEN ttl+1 ELSE ttl END ttl FROM(
																SELECT uraian_kegiatan,jenis,COUNT(*) ttl FROM kamus_kegiatan WHERE unsur_kegiatan='".$rw->unsur_kegiatan."' GROUP BY uraian_kegiatan,jenis
																) a ) b GROUP BY uraian_kegiatan) c";
															$rowspan=$this->ReferensiModel->LoadSQL($sql);
															if ($r==1){
																$html.='<tr>';
																$html.='<td rowspan="'.$rowspan.'" align="center">'.$n.'</td>';
																$html.='<td rowspan="'.$rowspan.'">'.strtoupper($rw->unsur_kegiatan).'</td>';
																$html.='<td colspan="10">'.$rw->uraian_kegiatan.'</td>';
																$html.='</tr>';
															}else{
																$html.='<tr>';
																$html.='<td colspan="10">'.$rw->uraian_kegiatan.'</td>';
																$html.='</td>';
															}
															$sql="SELECT * FROM (SELECT jenis,COUNT(*) ttl,MAX(nomor) nomor,MAX(hid) hid FROM  kamus_kegiatan WHERE jumlah_ak >0 
																	AND unsur_kegiatan='".$rw->unsur_kegiatan."' AND uraian_kegiatan='".$rw->uraian_kegiatan."'
																	GROUP BY jenis ) a ORDER BY nomor";
															//echo $sql;
															$cn2 = $this->db->query($sql);
															foreach ($cn2->result() as $rw2){
																
																
																if ($rw2->ttl>1){
																	$m++;
																	$html.='<tr>';
																	$html.='<td rowspan="'.($rw2->ttl+1).'" align="center">'.$m.'</td>';
																	$html.='<td colspan="9">'.$rw2->jenis.'</td>';
																	$html.='</tr>';
																
																	$sql="SELECT * FROM kamus_kegiatan WHERE jenis='".$rw2->jenis."' ORDER BY nomor";
																		//echo $sql;
																	$cn3 = $this->db->query($sql);
																	foreach ($cn3->result() as $rw3){
																		$k++;
																		if ($k==1){
																				$html.='<tr>';
																				$html.='<td colspan="2">'.$rw3->detil.'</td>';
																				$html.='<td></td>';						
																				if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
																				$html.='<td align="center">'.$ttl.'</td>';
																				$html.='<td align="center">'.$ttl.'</td>';
																				$html.='<td></td>';
																				if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';						
																				if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';
																				$html.='</tr>';
																				if (!empty($ttlakakhir[$rw2->hid])) $ttlakhir=$ttlakakhir[$rw2->hid]; else $ttlakhir=0;
																				$total+=($ttl);
																				$totalakhir+=($ttlakhir);
																			}else{																					
																				$html.='<tr>';
																				$html.='<td colspan="2">'.$rw3->detil.'</td>';
																				$html.='<td></td>';						
																				if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
																				$html.='<td align="center">'.$ttl.'</td>';
																				$html.='<td align="center">'.$ttl.'</td>';
																				$html.='<td></td>';
																				if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';						
																				if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';
																				$html.='</tr>';
																				if (!empty($ttlakakhir[$rw2->hid])) $ttlakhir=$ttlakakhir[$rw2->hid]; else $ttlakhir=0;
																				$total+=($ttl);
																				$totalakhir+=($ttlakhir);
																			}
																	}
																	$k=0;
																}else{
																	$sql="SELECT * FROM kamus_kegiatan WHERE jenis='".$rw2->jenis."' ORDER BY nomor";
																		//echo $sql;
																	$cn3 = $this->db->query($sql);
																	foreach ($cn3->result() as $rw3){
																			$m++;
																			$html.='<tr>';
																			$html.='<td align="center">'.$m.'</td>';
																			$html.='<td colspan="2">'.$rw3->detil.'</td>';
																			$html.='<td></td>';						
																			if (!empty($ttlak[$rw3->hid])) $ttl=$ttlak[$rw3->hid]; else $ttl=0;
																			$html.='<td align="center">'.$ttl.'</td>';
																			$html.='<td align="center">'.$ttl.'</td>';
																			$html.='<td></td>';
																			if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';						
																			if (!empty($ttlakakhir[$rw3->hid])) $html.='<td align="center">'.$ttlakakhir[$rw3->hid].'</td>'; else $html.='<td align="center">0</td>';
																			$html.='</tr>';
																			if (!empty($ttlakakhir[$rw2->hid])) $ttlakhir=$ttlakakhir[$rw2->hid]; else $ttlakhir=0;
																			$total+=($ttl);
																			$totalakhir+=($ttlakhir);
																	}
																	
																}
															}
															$m=0;
															
														}
														$html.='<tr><th colspan="5" style="text-align:center">TOTAL '.strtoupper($rw->unsur_kegiatan).'</th><th></th><th>'.$total.'</th><th>'.$total.'</th><th></th><th>'.$totalakhir.'</th><th>'.$totalakhir.'</th></tr>';
		$total=0;
		
		
		$sqlm="SELECT a.hid,output,UPPER(unsur_kegiatan) unsur_kegiatan,detil,nilai_ak,SUM(b.jml) jmlak,SUM(b.jml*b.nilai_ak) ttlak FROM kamus_kegiatan a JOIN dupak b ON a.hid=b.kegiatan_id WHERE jumlah_ak >0 
													AND jenjang_jabatan IN(SELECT jabatan FROM jenjang WHERE grade IN((SELECT grade-1 FROM jenjang WHERE jabatan LIKE '%$jenjang%'),(SELECT grade+1 FROM jenjang WHERE jabatan LIKE '%$jenjang%')))
													AND b.pemohon_id='".$phid."'  GROUP BY a.hid,output,unsur_kegiatan,detil,nilai_ak";
													
		//echo $sqlm;
												$n=0;$m=0;$l=0;$r=0;$total=0;$totalakhir=0;
												$sql="SELECT unsur_kegiatan,SUM(1)+1 ttl FROM ($sqlm) a GROUP BY unsur_kegiatan ORDER BY FIELD(unsur_kegiatan,'PENYULUHAN','PELAYANAN','PENGGERAKAN','PENGEMBANGAN')";
												//echo $sql;
												$cn = $this->db->query($sql);
												foreach ($cn->result() as $rw){
													$n++;
													$html.='<tr>';
													$html.='<td rowspan="'.($rw->ttl).'" align="center">'.$n.'</td>';
													$html.='<td rowspan="'.($rw->ttl).'">'.strtoupper($rw->unsur_kegiatan).'</td>';
													
													$sql="SELECT * FROM ($sqlm) a WHERE unsur_kegiatan='".$rw->unsur_kegiatan."'";
															//echo $sql;
													$cn2 = $this->db->query($sql);
													foreach ($cn2->result() as $rw2){
														$m++;
														if ($m==1){
															$html.='<td align="center">'.$m.'</td>';
															$html.='<td colspan="2">'.$rw2->detil.'</td>';
															$html.='<td></td>';
															if (!empty($ttlak[$rw2->hid])) $ttl=$ttlak[$rw2->hid]; else $ttl=0;
															$html.='<td align="center">'.$ttl.'</td>';
															$html.='<td align="center">'.$ttl.'</td>';
															$html.='<td></td>';
															if (!empty($ttlakakhir[$rw2->hid])) $html.='<td align="center">'.$ttlakakhir[$rw2->hid].'</td>'; else $html.='<td></td>';
															if (!empty($ttlakakhir[$rw2->hid])) $html.='<td align="center">'.$ttlakakhir[$rw2->hid].'</td>'; else $html.='<td></td>';
															$html.='</tr>';
															if (!empty($ttlakakhir[$rw2->hid])) $ttlakhir=$ttlakakhir[$rw2->hid]; else $ttlakhir=0;
															$total+=($ttl);
															$totalakhir+=($ttlakhir);
														}else{
															$html.='<tr>';
															$html.='<td align="center">'.$m.'</td>';
															$html.='<td colspan="2">'.$rw2->detil.'</td>';
															$html.='<td></td>';
															if (!empty($ttlak[$rw2->hid])) $ttl=$ttlak[$rw2->hid]; else $ttl=0;
															$html.='<td align="center">'.$ttl.'</td>';
															$html.='<td align="center">'.$ttl.'</td>';
															$html.='<td></td>';
															if (!empty($ttlakakhir[$rw2->hid])) $html.='<td align="center">'.$ttlakakhir[$rw2->hid].'</td>'; else $html.='<td></td>';
															if (!empty($ttlakakhir[$rw2->hid])) $html.='<td align="center">'.$ttlakakhir[$rw2->hid].'</td>'; else $html.='<td></td>';
															$html.='</tr>';
															if (!empty($ttlakakhir[$rw2->hid])) $ttlakhir=$ttlakakhir[$rw2->hid]; else $ttlakhir=0;
															$total+=($ttl);
															$totalakhir+=($ttlakhir);
														}
													
													}
													$html.='<tr><th colspan="3">TOTAL '.$rw->unsur_kegiatan.'</th><th></th><th>'.$total.'</th><th>'.$total.'</th><th></th><th>'.$totalakhir.'</th><th>'.$totalakhir.'</th></tr>';
													$m=0;$n=0;$totalakhir=0;$total=0;
												}
		
		$html.='</table>';
		 
		$html.='<table border="1" style="border-collapse:collapse" width="100%" cellpadding="2">
										<thead>
											<tr>
												<th>RANGKUMAN TOTAL ANGKA KREDIT</th>
												<th style="text-align: center">PENGAJUAN</th>
												<th style="text-align: center">NILAI AKHIR</th>
											</tr>
										</thead>
										<tbody>';
										
												$ttl=0;$ttlakhir=0;
												$sql="SELECT UPPER(b.unsur_kegiatan) unsur,ROUND(SUM(nilai_ak*jml),3) ttlak,ROUND(SUM(total_ak_penilai),3) ttlakakhir FROM dupak a JOIN kamus_kegiatan b ON a.kegiatan_id=b.hid WHERE pemohon_id='$phid' AND isnilai='1' GROUP BY UPPER(b.unsur_kegiatan) ORDER BY FIELD(unsur_kegiatan,'PENDIDIKAN DAN PELATIHAN','PENYULUHAN','PELAYANAN','PENGGERAKAN','PENGEMBANGAN','PENGEMBANGAN PROFESI','PENUNJANG TUGAS')";
												$cn2 = $this->db->query($sql);
												foreach ($cn2->result() as $rw2){
													$html.='<tr>';
													$html.='<td>'.$rw2->unsur.'</td>';
													$html.='<td align="center">'.$rw2->ttlak.'</td>';
													$html.='<td align="center">'.$rw2->ttlakakhir.'</td>';
													$html.='</tr>';
													$ttl+=$rw2->ttlak;
													$ttlakhir+=$rw2->ttlakakhir;
													
												}
												$html.='<tr><th style="text-align:center">TOTAL HASIL PENILAIAN</th><th style="text-align:center">'.$ttl.'</th><th style="text-align:center">'.$ttlakhir.'</th></tr>';
											
										$html.='</tbody></table>';
		
		//echo $html;exit();
		
		$mpdf->curlAllowUnsafeSslRequests = true;
		$mpdf->WriteHTML($html);
		$file='PAK_'.$nip.'.pdf';
		$mpdf->Output($file,'I');
		
	}
	function closetags ( $html )
        {
        #put all opened tags into an array
        preg_match_all ( "#<([a-z]+)( .*)?(?!/)>#iU", $html, $result );
        $openedtags = $result[1];

        #put all closed tags into an array
        preg_match_all ( "#</([a-z]+)>#iU", $html, $result );
        $closedtags = $result[1];
        $len_opened = count ( $openedtags );

        # all tags are closed
        if( count ( $closedtags ) == $len_opened )
        {
            return $html;
        }
        $openedtags = array_reverse ( $openedtags );

        # close tags
        for( $i = 0; $i < $len_opened; $i++ )
        {
            if ( !in_array ( $openedtags[$i], $closedtags ) )
            {
                $html .= "</" . $openedtags[$i] . ">";
            }
            else
            {
                unset ( $closedtags[array_search ( $openedtags[$i], $closedtags)] );
            }
        }
        return $html;
    }
	public function formpenilaian(){
		$data['action']='formpenilaian';
		$data['judulpage']['title'] = 'Form Penilaian PAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function nilaibap(){
		$data['action']='nilaibap';
		$data['judulpage']['title'] = 'Berita Acara Penilaian PAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function nilaipak(){
		$data['action']='nilaipak';
		$data['judulpage']['title'] = 'Nilai PAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function penilaian(){
		$data['action']='penilaian';
		$data['judulpage']['title'] = 'Penilaian PAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function detildupak(){
		$data['action']='detildupak';
		$data['judulpage']['title'] = 'Detil DUPAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function formdupak(){
		$data['action']='daftardupak';
		$data['judulpage']['title'] = 'Daftar Form DUPAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function dokumen(){
		$data['action']='dokumen';
		$data['judulpage']['title'] = 'Dokumen DUPAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function detildokumen(){
		$data['action']='detildokumen';
		$data['judulpage']['title'] = 'Detil Dokumen DUPAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function seleksi(){
		$data['action']='seleksi';
		$data['judulpage']['title'] = 'Seleksi Dokumen DUPAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function distribusi(){
		$data['action']='distribusi';
		$data['judulpage']['title'] = 'Distribusi Penilaian DUPAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
	public function dtldistribusi(){
		$data['action']='dtldistribusi';
		$data['judulpage']['title'] = 'Detil Distribusi Penilaian DUPAK';
		$this->load->view('menus/Header',$data); 
		$this->load->view('proses/ProsesView',$data);
	}
}
