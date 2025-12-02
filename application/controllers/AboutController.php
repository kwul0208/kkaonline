<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AboutController extends CI_Controller {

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
	
	public function getreport1allprov(){
		$this->load->model('ReportModel');
		$list = $this->ReportModel->get_datatables();
        $ldata = array();
        $no = $_POST['start'];
        foreach ($list as $data) {
            $no++;
            $row = array();
			
            $row[] = $data->id;
            //$row[] = $data->name;
			$row[] = '<a href="#" onclick="openTblRegency('.$data->id.','."'".$data->name."'".')">'.$data->name.'</a>';
            $row[] = $data->districts_count;
            $row[] = $data->bkbkec;
            $row[] = $data->skadakec;
            $row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
            $ldata[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->ReportModel->count_all(),
                        "recordsFiltered" => $this->ReportModel->count_filtered(),
                        "data" => $ldata,
                );
        //output to json format
        echo json_encode($output);
	}
	public function getreport1regency(){
		$this->load->model('ReportModel');
		
		$province=$this->input->post('province_id');
		
		$list = $this->ReportModel->get_datatablesr($province);
        $ldata = array();
        $no = $_POST['start'];
        foreach ($list as $data) {
            $no++;
            $row = array();
			
            $row[] = $data->id;
            //$row[] = $data->name;
			$row[] = '<a href="#" onclick="openTblDistrict('.$data->id.','."'".$data->name."'".')">'.$data->name.'</a>';
            $row[] = $data->districts_count;
            $row[] = $data->bkbkec;
            $row[] = $data->skadakec;
            $row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
            $ldata[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->ReportModel->count_allr($province),
                        "recordsFiltered" => $this->ReportModel->count_filteredr($province),
                        "data" => $ldata,
                );
        //output to json format
        echo json_encode($output);
	}
	public function getreport1district(){
		$this->load->model('ReportModel');
		
		
		
		$province=$this->input->post('regency_id');
		
		$list = $this->ReportModel->get_datatablesd($province);
        $ldata = array();
        $no = $_POST['start'];
        foreach ($list as $data) {
            $no++;
            $row = array();
			
            $row[] = $data->id;
            $row[] = $data->name;
            $row[] = $data->districts_count;
            $row[] = $data->bkbkec;
            $row[] = $data->skadakec;
            $row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
			$row[] = $data->sktdkkec;
            $ldata[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->ReportModel->count_alld($province),
                        "recordsFiltered" => $this->ReportModel->count_filteredd($province),
                        "data" => $ldata,
                );
        //output to json format
        echo json_encode($output);
	}
	public function getallprovince(){
		$sql="SELECT DISTINCT id,name FROM province ORDER BY name";
		
		$data="";
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			$data.= '"'.$rw->id.'":"'.$rw->name.'",';
		}

		//header('Content-Type: application/json');
		echo "{".substr($data,0,strlen($data)-1)."}";
	}
	public function getregency(){
		//$sql="SELECT DISTINCT KodeKabupaten,Kabupaten FROM bkb_alamat_detail WHERE  KodeProvinsi='".$this->input->get('provinceID')."' ORDER BY Kabupaten";
		
		$sql="SELECT id,name FROM city WHERE province_id='".$this->input->get('provinceID')."'";
		
		$data="";
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			$data.= '"'.$rw->id.'":"'.$rw->name.'",';
		}

		//header('Content-Type: application/json');
		echo "{".substr($data,0,strlen($data)-1)."}";
	}
	public function getdistrict(){
		//$sql="SELECT DISTINCT KodeKabupaten,Kabupaten FROM bkb_alamat_detail WHERE  KodeProvinsi='".$this->input->get('provinceID')."' ORDER BY Kabupaten";
		
		$sql="SELECT id,name FROM district WHERE city_id='".$this->input->get('regencyId')."'";
		
		$data="";
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			$data.= '"'.$rw->id.'":"'.$rw->name.'",';
		}

		//header('Content-Type: application/json');
		echo "{".substr($data,0,strlen($data)-1)."}";
	}
	public function fullprovinces(){
		$sql="SELECT a.id,name,sum(1) ttl,longitude,latitude 
				FROM province a LEFT JOIN bkb_alamat_detail b ON b.provinsi=a.name GROUP BY a.id,name,longitude,latitude";
		$sql="SELECT a.*,ROUND(ttl2/jmlkab*100) prosen FROM(
			SELECT a.id,name,sum(1) ttl,longitude,latitude,
			(SELECT COUNT(*) FROM city WHERE province_id=a.id) jmlkab,
			COUNT(DISTINCT kabupaten) ttl2 
							FROM province a LEFT JOIN bkb_alamat_detail b ON b.provinsi=a.name GROUP BY a.id,name,longitude,latitude) a";
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			$data[] = [
                'id' =>  $rw->id,
                'latitude' =>  $rw->latitude,
                'longitude' =>  $rw->longitude,
                'percentage' =>  $rw->prosen,
            ];
		}
		header('Content-Type: application/json');
		echo json_encode($data);
	}
	public function fulldistrict(){
		
		//var_dump($_POST);
		
		
		$latitude=$this->input->post('latitude');
		$longitude=$this->input->post('longitude');
		$radius=$this->input->post('radius');
		
		$province_id = $this->input->post('province_id');
        $regency_id = $this->input->post('regency_id');
        $district_id = $this->input->post('district_id');
		
		$sql="SELECT * FROM(SELECT b.*,(
            111.111 * DEGREES(
                    ACOS(
                        LEAST(
                            1.0, COS(RADIANS(b.Latitude)) 
                            * COS(RADIANS('.$latitude.')) 
                            * COS(RADIANS(b.Longitude - '.$longitude.'))
                            + SIN(RADIANS(b.Latitude))
                            * SIN(RADIANS('.$latitude.'))
                            )
                        )
                    ) 
        ) AS distance FROM district b WHERE city_id='".$regency_id."') a";
		
		$data=array();
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			$data[] = [
                'id' =>  $rw->id,
                'latitude' =>  $rw->latitude,
                'longitude' =>  $rw->longitude,
                'name' =>  $rw->name,
				'distance'=>$rw->distance
            ];
		}
		header('Content-Type: application/json');
		echo json_encode($data);
		
	}
	public function getpopupdata(){
		
		
		$sql="SELECT a.name,COUNT(DISTINCT kecamatan) ttl,COUNT(DISTINCT kabupaten) ttl2,COUNT(*) ttlbkb FROM province a LEFT JOIN bkb_alamat_detail b ON b.provinsi=a.name WHERE a.id='".$this->input->post('province_id')."' GROUP BY a.name";
		$sql="SELECT a.*,ROUND(ttl2/jmlkab*100) prosen FROM(
				SELECT a.name,
				(SELECT COUNT(*) FROM city WHERE province_id=a.id) jmlkab,
				COUNT(DISTINCT kecamatan) ttl,COUNT(DISTINCT kabupaten) ttl2,COUNT(*) ttlbkb FROM province a LEFT JOIN bkb_alamat_detail b ON b.provinsi=a.name 
				WHERE a.id='".$this->input->post('province_id')."' GROUP BY a.name) a";
		$query = $this->db->query($sql);
		$rw=$query->row();
		
		$data=array(
			'province'=>$rw->name,
			'ttl_kec'=>$rw->ttl,
			'ttl_kab'=>$rw->ttl2,
			'ttl_bkb'=>$rw->ttlbkb,
			'percentage'=>$rw->prosen
		);
		
		header('Content-Type: application/json');
		echo json_encode($data);
	}
	public function getdistrictpopupdata(){
		$sql="SELECT name,ROUND(ttl/jmlkel*100) prosen,ttl,ttl2,ttlbkb FROM(
			SELECT d.name,
			(SELECT COUNT(*) FROM subdistrict WHERE district_id=d.id) jmlkel,
			COUNT(DISTINCT kelurahan) ttl,
            COUNT(DISTINCT kelurahan) ttl2,
            COUNT(*) ttlbkb 
			FROM province a 
            LEFT JOIN bkb_alamat_detail b ON b.provinsi=a.name 
			JOIN city c ON c.province_id=a.id
            JOIN district d ON d.city_id=c.id
			WHERE d.id='".$this->input->post('district_id')."' AND b.kabupaten=REPLACE(c.name,'Kab. ','') GROUP BY a.name) a";
		$query = $this->db->query($sql);
		$rw=$query->row();
		
		$data=array(
			'district'=>$rw->name,
			'ttl_kel'=>$rw->ttl,
			'percentage'=>$rw->prosen,
			'ttl_bkb'=>$rw->ttlbkb
		);
		
		header('Content-Type: application/json');
		echo json_encode($data);
	}
	public function getregencypopupdata(){
		
		//var_dump($_POST);
		$sql="SELECT c.name,COUNT(DISTINCT kecamatan) ttl,COUNT(DISTINCT kelurahan) ttl2,COUNT(*) ttlbkb 
				FROM province a LEFT JOIN bkb_alamat_detail b ON b.provinsi=a.name 
				JOIN city c ON c.province_id=a.id
				WHERE c.id='".$this->input->post('regency_id')."' AND b.kabupaten=REPLACE(c.name,'Kab. ','') GROUP BY a.name";
		$sql="SELECT name,ROUND(ttl/jmlkec*100) prosen,ttl,ttl2,ttlbkb FROM(
			SELECT c.name,
			(SELECT COUNT(*) FROM district WHERE city_id=c.id) jmlkec,
			COUNT(DISTINCT kecamatan) ttl,COUNT(DISTINCT kelurahan) ttl2,COUNT(*) ttlbkb 
			FROM province a LEFT JOIN bkb_alamat_detail b ON b.provinsi=a.name 
			JOIN city c ON c.province_id=a.id
			WHERE c.id='".$this->input->post('regency_id')."' AND b.kabupaten=REPLACE(c.name,'Kab. ','') GROUP BY a.name) a";
		$query = $this->db->query($sql);
		$rw=$query->row();
		
		$data=array(
			'regency'=>$rw->name,
			'ttl_kec'=>$rw->ttl,
			'percentage'=>$rw->prosen,
			'ttl_kel'=>$rw->ttl2,
			'ttl_bkb'=>$rw->ttlbkb
		);
		
		header('Content-Type: application/json');
		echo json_encode($data);
	}
	public function fullregency(){
		
		//var_dump($_POST);
		
		$latitude=$this->input->post('latitude');
		$longitude=$this->input->post('longitude');
		$radius=$this->input->post('radius');
		
		$sql="SELECT * FROM (SELECT b.*,(
            111.111 * DEGREES(
                    ACOS(
                        LEAST(
                            1.0, COS(RADIANS(b.Latitude)) 
                            * COS(RADIANS('.$latitude.')) 
                            * COS(RADIANS(b.Longitude - '.$longitude.'))
                            + SIN(RADIANS(b.Latitude))
                            * SIN(RADIANS('.$latitude.'))
                            )
                        )
                    ) 
        ) AS distance FROM city b WHERE province_id='".$this->input->post('province_id')."') a";
		
		$data=array();
		
		$query = $this->db->query($sql);
		foreach ($query->result() as $rw){
			$data[] = [
                'id' =>  $rw->id,
                'latitude' =>  $rw->latitude,
                'longitude' =>  $rw->longitude,
                'name' =>  $rw->name,
				'distance'=>$rw->distance
            ];
		}
		header('Content-Type: application/json');
		echo json_encode($data);
		
	}
	public function index(){
		
		$data['action']='index';
		$data['judulpage']['title'] = 'Tentang Kami';
		$this->load->view('sites/Header',$data); 
		$this->load->view('sites/AboutView',$data);
	}
	public function bkb(){
		
		$data['action']='index';
		$data['judulpage']['title'] = 'Basis Wilayah';
		$this->load->view('sites/Header',$data); 
		$this->load->view('sites/BKBView',$data);
	}
	public function kka(){
		
		$data['action']='index';
		$data['judulpage']['title'] = 'Data BKB';
		$this->load->view('sites/Header',$data); 
		$this->load->view('sites/DataKKAView',$data);
	}
	public function report1(){
		
		$data['action']='report1';
		$data['judulpage']['title'] = 'Berdasarkan Identitas dan Informasi Kelompok Kegiatan';
		$this->load->view('sites/Header',$data); 
		$this->load->view('sites/ReportView',$data);
	}
	public function report2(){
		
		$data['action']='report2';
		$data['judulpage']['title'] = 'Berdasarkan Materi dan Sarana yang dimiliki';
		$this->load->view('sites/Header',$data); 
		$this->load->view('sites/Report2View',$data);
	}
	public function report3(){
		
		$data['action']='report2';
		$data['judulpage']['title'] = 'Jumlah Kader dan Anggota';
		$this->load->view('sites/Header',$data); 
		$this->load->view('sites/Report3View',$data);
	}
	
}
