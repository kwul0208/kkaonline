<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->helper('form');
		$this->load->helper('url');
		$this->load->model('UserModel');
		$this->load->model('ProsesModel');
		$this->load->model('ReferensiModel');
		
		if( !$this->session->userdata('isLoggedInAdmin') ) {
			redirect('login/show_login');
		}
		
	}
	function xlsrptkka(){
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$jenis=$this->input->post('jenis');
		
		if ($jenis==1) $sql2=" AND umur <=36";
		if ($jenis==2) $sql2=" AND umur >36";
		
		$sql="SELECT fld,umur,jml,sesuai,tdksesuai,CASE WHEN jml>0 THEN (sesuai/jml) ELSE 0 END prosen FROM(
			SELECT c.province_id fld,umur,SUM(1) jml,SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) sesuai,SUM(CASE WHEN IFNULL(e.status,'')<>'1' AND e.children_id IS NOT NULL THEN 1 ELSE 0 END) tdksesuai  
						FROM children a  JOIN users c ON a.user_id=c.id JOIN province d ON c.province_id=d.id LEFT JOIN kka_v e ON a.id=e.children_id
						WHERE umur IS NOT NULL $sql2
						GROUP BY c.province_id,umur WITH ROLLUP
			) a";
		//echo $sql;
		$judul="Provinsi";
		if ($prop!='') {
			$sql="SELECT fld,umur,jml,sesuai,tdksesuai,CASE WHEN jml>0 THEN (sesuai/jml) ELSE 0 END prosen FROM(
			SELECT c.city_id fld,umur,SUM(1) jml,SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) sesuai,SUM(CASE WHEN IFNULL(e.status,'')<>'1' AND e.children_id IS NOT NULL THEN 1 ELSE 0 END) tdksesuai  
						FROM children a  JOIN users c ON a.user_id=c.id JOIN province d ON c.province_id=d.id LEFT JOIN kka_v e ON a.id=e.children_id
						WHERE umur IS NOT NULL AND c.province_id='$prop' $sql2
						GROUP BY c.city_id,umur WITH ROLLUP
			) a";
			$judul="Kabupaten/Kota";
		}
		if ($kab!='') {
			$sql="SELECT fld,umur,jml,sesuai,tdksesuai,CASE WHEN jml>0 THEN (sesuai/jml) ELSE 0 END prosen FROM(
			SELECT c.kecamatan_id fld,umur,SUM(1) jml,SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) sesuai,SUM(CASE WHEN IFNULL(e.status,'')<>'1' AND e.children_id IS NOT NULL THEN 1 ELSE 0 END) tdksesuai  
						FROM children a  JOIN users c ON a.user_id=c.id JOIN province d ON c.province_id=d.id LEFT JOIN kka_v e ON a.id=e.children_id
						WHERE umur IS NOT NULL AND c.province_id='$prop' AND c.city_id='$kab' $sql2
						GROUP BY c.kecamatan_id,umur WITH ROLLUP
			) a";
			$judul="Kecamatan";
		}
		if ($kec!='') {
			$sql="SELECT fld,umur,jml,sesuai,tdksesuai,CASE WHEN jml>0 THEN (sesuai/jml) ELSE 0 END prosen FROM(
			SELECT c.kelurahan_id fld,umur,SUM(1) jml,SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) sesuai,SUM(CASE WHEN IFNULL(e.status,'')<>'1' AND e.children_id IS NOT NULL THEN 1 ELSE 0 END) tdksesuai  
						FROM children a  JOIN users c ON a.user_id=c.id JOIN province d ON c.province_id=d.id LEFT JOIN kka_v e ON a.id=e.children_id
						WHERE umur IS NOT NULL AND c.province_id='$prop' AND c.city_id='$kab' AND c.kecamatan_id='$kec' $sql2
						GROUP BY c.kelurahan_id,umur WITH ROLLUP
			) a";
			$judul="Kelurahan";
		}
			
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$data1[$rw->fld][$rw->umur]=$rw->sesuai;
			$data2[$rw->fld][$rw->umur]=$rw->tdksesuai;
			$data3[$rw->fld][$rw->umur]=round($rw->prosen,2);
		}
		
		
		
		if ($jenis==2) {
			$sql="SELECT * FROM tugas_kka WHERE umur >36 ORDER BY umur";
			$cn = $this->db->query($sql);
			foreach ($cn->result() as $rw){
				$akol[]=$rw->umur;
			}				
			
		}
		
		require_once 'assets/plugins/phpxls1.8/Classes/PHPExcel.php';
		if ($jenis==1) $objPHPExcel = PHPExcel_IOFactory::load('assets/templates/rptkka1.xlsx');
		if ($jenis==2) $objPHPExcel = PHPExcel_IOFactory::load('assets/templates/rptkka2.xlsx');
		
		// style
		require_once 'assets/plugins/style.php';
		
		$objPHPExcel->getActiveSheet()->setCellValue('B6', $judul);
		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'Provinsi : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM province WHERE id='$prop'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A3', 'Kabupaten/Kota : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM city WHERE id='$kab'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A4', 'Kecamatan : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM district WHERE id='$kec'"));
		
		$n=0;
		
		if ($prop=='') $sql="SELECT * FROM province";
		if ($prop!='') $sql="SELECT * FROM city WHERE province_id='$prop' ORDER BY name";
		if ($kab!='') $sql="SELECT * FROM district WHERE province_id='$prop' AND city_id='$kab' ORDER BY name";
		if ($kec!='') $sql="SELECT * FROM subdistrict WHERE province_id='$prop' AND city_id='$kab' AND district_id='$kec' ORDER BY name";
		
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$n++;
			$fr=$n+8;
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$fr, $n);	
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$fr, $rw->name, PHPExcel_Cell_DataType::TYPE_STRING);
			if (!empty($data1[$rw->id][''])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $fr, $data1[$rw->id]['']); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $fr,0);
			if (!empty($data2[$rw->id][''])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $fr, $data2[$rw->id]['']); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $fr,0);
			if (!empty($data3[$rw->id][''])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $fr, $data3[$rw->id]['']); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $fr,0);
			$objPHPExcel->getActiveSheet()->getStyle(PHPExcel_Cell::stringFromColumnIndex(4).$fr)->getNumberFormat()->applyFromArray(array('code' => PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00));
						
			if ($jenis==1){
				for ($i=1;$i<=36;$i++){
					if (!empty($data1[$rw->id][$i])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+5, $fr, $data1[$rw->id][$i]); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+5, $fr,0);
					if (!empty($data2[$rw->id][$i])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+6, $fr, $data2[$rw->id][$i]); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+6, $fr,0);
					if (!empty($data3[$rw->id][$i])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+7, $fr, $data3[$rw->id][$i]); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+7, $fr,0);
					$objPHPExcel->getActiveSheet()->getStyle(PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+7).$fr)->getNumberFormat()->applyFromArray(array('code' => PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00));
				}
				$objPHPExcel->getActiveSheet()->setCellValue('DJ'.$fr, '=C'.$fr.'+D'.$fr);
			}
			if ($jenis==2){
				for ($i=0;$i< count($akol);$i++){
					
					if (!empty($data1[$rw->id][$akol[$i]])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i)*3)+5, $fr, $data1[$rw->id][$akol[$i]]); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i)*3)+5, $fr,0);
					if (!empty($data2[$rw->id][$akol[$i]])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i)*3)+6, $fr, $data2[$rw->id][$akol[$i]]); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i)*3)+6, $fr,0);
					if (!empty($data3[$rw->id][$akol[$i]])) $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i)*3)+7, $fr, $data3[$rw->id][$akol[$i]]); else $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i)*3)+7, $fr,0);
					$objPHPExcel->getActiveSheet()->getStyle(PHPExcel_Cell::stringFromColumnIndex((($i)*3)+7).$fr)->getNumberFormat()->applyFromArray(array('code' => PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00));
					
				}
				$objPHPExcel->getActiveSheet()->setCellValue('AJ'.$fr, '=C'.$fr.'+D'.$fr);
			}
			
		}
		
		
		$fr++;
		$objPHPExcel->getActiveSheet()->setCellValue('A'.$fr,'TOTAL');	
		$objPHPExcel->getActiveSheet()->mergeCells('A'.$fr.':B'.$fr);
		$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $fr, '=SUM(C9:C'.($fr-1).')');
		$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $fr, '=SUM(D9:D'.($fr-1).')');
		$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $fr, '=C'.$fr.'/(C'.$fr.'+D'.$fr.')');
		$objPHPExcel->getActiveSheet()->getStyle(PHPExcel_Cell::stringFromColumnIndex(4).$fr)->getNumberFormat()->applyFromArray(array('code' => PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00));
		
		
		if ($jenis==1){
				for ($i=1;$i<=36;$i++){
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+5, $fr,'=SUM('.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+5).'9:'.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+5).($fr-1).')');
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+6, $fr,'=SUM('.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+6).'9:'.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+6).($fr-1).')');
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+7, $fr,'='.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+5).$fr.'/('.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+5).$fr.'+'.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+6).$fr.')');
					$objPHPExcel->getActiveSheet()->getStyle(PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+7).$fr)->getNumberFormat()->applyFromArray(array('code' => PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00));
				}
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(113, $fr, '=SUM(DJ9:DJ'.($fr-1).')');
		}
		if ($jenis==2){
				for ($i=1;$i<=count($akol);$i++){
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+5, $fr,'=SUM('.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+5).'9:'.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+5).($fr-1).')');
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+6, $fr,'=SUM('.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+6).'9:'.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+6).($fr-1).')');
					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow((($i-1)*3)+7, $fr,'='.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+5).$fr.'/('.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+5).$fr.'+'.PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+6).$fr.')');
					$objPHPExcel->getActiveSheet()->getStyle(PHPExcel_Cell::stringFromColumnIndex((($i-1)*3)+7).$fr)->getNumberFormat()->applyFromArray(array('code' => PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00));
				}
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(35, $fr, '=SUM(AJ9:AJ'.($fr-1).')');
		}
		
		
		if ($jenis==1) $objPHPExcel->getActiveSheet()->getStyle('A9:DJ'.$fr)->applyFromArray($styleArray4);
		if ($jenis==2) $objPHPExcel->getActiveSheet()->getStyle('A9:AJ'.$fr)->applyFromArray($styleArray4);
		
		$objPHPExcel->getActiveSheet()->freezePane('C9');
		$objPHPExcel->getActiveSheet()->setShowGridlines(false);
		$filename="rekapkka".$this->session->userdata('userName').date('YmdHis').".xls";
		
		
		if(ob_get_length() > 0) {ob_end_clean();}
		
		// Redirect output to a client’s web browser (Excel5)
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=\"".$filename."\"");
		header("Cache-Control: max-age=0");

		// Save Excel 2007 file
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		//$objWriter->save(str_replace('.php', '.xls', __FILE__));
		$objWriter->save("php://output");
		exit;
	}
	function tampilrptkka(){
		
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$jenis=$this->input->post('jenis');
		
		if ($jenis==1) $sql2=" AND umur <=36";
		if ($jenis==2) $sql2=" AND umur >36";
		
		$sql="SELECT fld,umur,jml,sesuai,tdksesuai,CASE WHEN jml>0 THEN (sesuai/jml)*100 ELSE 0 END prosen FROM(
			SELECT c.province_id fld,umur,SUM(1) jml,SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) sesuai,SUM(CASE WHEN IFNULL(e.status,'')<>'1' AND e.children_id IS NOT NULL THEN 1 ELSE 0 END) tdksesuai  
						FROM children a  JOIN users c ON a.user_id=c.id JOIN province d ON c.province_id=d.id LEFT JOIN kka_v e ON a.id=e.children_id
						WHERE umur IS NOT NULL $sql2
						GROUP BY c.province_id,umur WITH ROLLUP
			) a";
		//echo $sql;
		$judul="Provinsi";
		if ($prop!='') {
			$sql="SELECT fld,umur,jml,sesuai,tdksesuai,CASE WHEN jml>0 THEN (sesuai/jml)*100 ELSE 0 END prosen FROM(
			SELECT c.city_id fld,umur,SUM(1) jml,SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) sesuai,SUM(CASE WHEN IFNULL(e.status,'')<>'1' AND e.children_id IS NOT NULL THEN 1 ELSE 0 END) tdksesuai  
						FROM children a  JOIN users c ON a.user_id=c.id JOIN province d ON c.province_id=d.id LEFT JOIN kka_v e ON a.id=e.children_id
						WHERE umur IS NOT NULL AND c.province_id='$prop' $sql2
						GROUP BY c.city_id,umur WITH ROLLUP
			) a";
			$judul="Kabupaten/Kota";
		}
		if ($kab!='') {
			$sql="SELECT fld,umur,jml,sesuai,tdksesuai,CASE WHEN jml>0 THEN (sesuai/jml)*100 ELSE 0 END prosen FROM(
			SELECT c.kecamatan_id fld,umur,SUM(1) jml,SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) sesuai,SUM(CASE WHEN IFNULL(e.status,'')<>'1' AND e.children_id IS NOT NULL THEN 1 ELSE 0 END) tdksesuai  
						FROM children a  JOIN users c ON a.user_id=c.id JOIN province d ON c.province_id=d.id LEFT JOIN kka_v e ON a.id=e.children_id
						WHERE umur IS NOT NULL AND c.province_id='$prop' AND c.city_id='$kab' $sql2
						GROUP BY c.kecamatan_id,umur WITH ROLLUP
			) a";
			$judul="Kecamatan";
		}
		if ($kec!='') {
			$sql="SELECT fld,umur,jml,sesuai,tdksesuai,CASE WHEN jml>0 THEN (sesuai/jml)*100 ELSE 0 END prosen FROM(
			SELECT c.kelurahan_id fld,umur,SUM(1) jml,SUM(CASE WHEN status='1' THEN 1 ELSE 0 END) sesuai,SUM(CASE WHEN IFNULL(e.status,'')<>'1' AND e.children_id IS NOT NULL THEN 1 ELSE 0 END) tdksesuai  
						FROM children a  JOIN users c ON a.user_id=c.id JOIN province d ON c.province_id=d.id LEFT JOIN kka_v e ON a.id=e.children_id
						WHERE umur IS NOT NULL AND c.province_id='$prop' AND c.city_id='$kab' AND c.kecamatan_id='$kec' $sql2
						GROUP BY c.kelurahan_id,umur WITH ROLLUP
			) a";
			$judul="Kelurahan";
		}
			
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$data1[$rw->fld][$rw->umur]=$rw->sesuai;
			$data2[$rw->fld][$rw->umur]=$rw->tdksesuai;
			$data3[$rw->fld][$rw->umur]=round($rw->prosen,2);
		}
		
		
			
		echo '<table class="table table-striped table-bordered">';
		echo '<thead>';
		echo '<tr>';
		echo '<th rowspan="3">No</th>';
		echo '<th rowspan="3">'.$judul.'</th>';
		echo '<th rowspan="2" colspan="3">Total</th>';
		if ($jenis==1) echo '<th colspan="108">Usia (Bulan)</th>';
		if ($jenis==2) {
			$sql="SELECT * FROM tugas_kka WHERE umur >36 ORDER BY umur";
			$cn = $this->db->query($sql);
			foreach ($cn->result() as $rw){
				$akol[]=$rw->umur;
			}				
			echo '<th colspan="'.(count($akol)*3).'">Usia (Bulan)</th>';
		}
		echo '</tr>';
		
		if ($jenis==1){
			// looping 1-36
			echo '<tr>';
			for ($i=1;$i<=36;$i++){
				echo '<th colspan="3" align="center">'.$i.' bulan</th>';
			}
			echo '</tr>';
			echo '<tr>';
				echo '<th align="center">Sesuai</th>';
				echo '<th align="center">Tidak Sesuai</th>';
				echo '<th align="center">Prosen</th>';
			for ($i=1;$i<=36;$i++){
				echo '<th align="center">Sesuai</th>';
				echo '<th align="center">Tidak Sesuai</th>';
				echo '<th align="center">Prosen</th>';
			}
			echo '</tr>';
		}
		if ($jenis==2){
			echo '<tr>';
			for ($i=0;$i< count($akol);$i++){
				echo '<th colspan="3" align="center">'.$akol[$i].' bulan</th>';
			}
			echo '</tr>';
			echo '<tr>';
			echo '<th align="center">Sesuai</th>';
				echo '<th align="center">Tidak Sesuai</th>';
				echo '<th align="center">Prosen</th>';
			for ($i=0;$i< count($akol);$i++){
				echo '<th align="center">Sesuai</th>';
				echo '<th align="center">Tidak Sesuai</th>';
				echo '<th align="center">Prosen</th>';
			}
			echo '</tr>';
			
		}
		
		echo '</thead>';
		
		$n=0;
		
		if ($prop=='') $sql="SELECT * FROM province";
		if ($prop!='') $sql="SELECT * FROM city WHERE province_id='$prop' ORDER BY name";
		if ($kab!='') $sql="SELECT * FROM district WHERE province_id='$prop' AND city_id='$kab' ORDER BY name";
		if ($kec!='') $sql="SELECT * FROM subdistrict WHERE province_id='$prop' AND city_id='$kab' AND district_id='$kec' ORDER BY name";
		
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$n++;
			echo '<tr>';
			echo '<td>'.$n.'</td>';
			echo '<td>'.$rw->name.'</td>';
			if (!empty($data1[$rw->id][''])) echo '<td>'.$data1[$rw->id][''].'</td>'; else echo '<td>0</td>';
			if (!empty($data2[$rw->id][''])) echo '<td>'.$data2[$rw->id][''].'</td>'; else echo '<td>0</td>';
			if (!empty($data3[$rw->id][''])) echo '<td>'.$data3[$rw->id][''].'%</td>'; else echo '<td>0%</td>';
			if ($jenis==1){
				for ($i=1;$i<=36;$i++){
					if (!empty($data1[$rw->id][$i])) echo '<td>'.$data1[$rw->id][$i].'</td>'; else echo '<td>0</td>';
					if (!empty($data2[$rw->id][$i])) echo '<td>'.$data2[$rw->id][$i].'</td>'; else echo '<td>0</td>';
					if (!empty($data3[$rw->id][$i])) echo '<td>'.$data3[$rw->id][$i].'%</td>'; else echo '<td>0%</td>';
				}
			}
			if ($jenis==2){
				for ($i=0;$i< count($akol);$i++){
					if (!empty($data1[$rw->id][$akol[$i]])) echo '<td>'.$data1[$rw->id][$akol[$i]].'</td>'; else echo '<td>0</td>';
					if (!empty($data2[$rw->id][$akol[$i]])) echo '<td>'.$data2[$rw->id][$akol[$i]].'</td>'; else echo '<td>0</td>';
					if (!empty($data3[$rw->id][$akol[$i]])) echo '<td>'.$data3[$rw->id][$akol[$i]].'%</td>'; else echo '<td>0%</td>';
				}
			}
			echo '</tr>';
		}
		
		echo '</table>';
				
	}
	function xlsrptkeluarga(){
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		
		$sql="SELECT a.id,a.name,a.province_id,a.city_id,a.kecamatan_id,a.kelurahan_id,
		c.name provinsi,d.name kota,e.name kecamatan,f.name kelurahan,
		b.name namaanak,DATE_FORMAT(b.birthdate,'%d-%m-%Y') tgllahir,
		TIMESTAMPDIFF(MONTH, birthdate, now() ) % 12 umur,g.umur umurkka,
		CASE WHEN g.status='1' THEN 'Sesuai' WHEN g.status is null AND g.umur IS NOT NULL THEN 'Tidak Sesuai' ELSE '' END status,
		h.namakelompok,iskms kms,isposyandu posyandu 	 		
		FROM users a LEFT JOIN children b ON a.id=b.user_id
		LEFT JOIN province c ON a.province_id=c.id
		LEFT JOIN city d ON a.city_id=d.id
		LEFT JOIN district e ON a.kecamatan_id=e.id
		LEFT JOIN subdistrict f ON a.kelurahan_id=f.id
		LEFT JOIN kka_v g ON b.id=g.children_id 
		LEFT JOIN bkb_alamat_detail h ON a.bkb=h.id
		WHERE 1  AND children_id IS NOT NULL $sql2";
		
		require_once 'assets/plugins/phpxls1.8/Classes/PHPExcel.php';
		$objPHPExcel = PHPExcel_IOFactory::load('assets/templates/rptkka3.xlsx');
		
		// style
		require_once 'assets/plugins/style.php';
		
		//$objPHPExcel->getActiveSheet()->setCellValue('B6', $judul);
		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'Provinsi : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM province WHERE id='$prop'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A3', 'Kabupaten/Kota : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM city WHERE id='$kab'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A4', 'Kecamatan : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM district WHERE id='$kec'"));
		
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			
			$n++;
			$fr=$n+6;
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$fr, $n);	
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$fr, $rw->provinsi, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$fr, $rw->kota, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$fr, $rw->kecamatan, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$fr, $rw->kelurahan, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$fr, $rw->name, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$fr, $rw->namakelompok, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$fr, $rw->kms, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$fr, $rw->posyandu, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$fr, $rw->namaanak, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$fr, $rw->tgllahir, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$fr, $rw->umur, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$fr, $rw->status, PHPExcel_Cell_DataType::TYPE_STRING);
		}
		$objPHPExcel->getActiveSheet()->getStyle('A7:M'.$fr)->applyFromArray($styleArray4);
		
		$objPHPExcel->getActiveSheet()->setShowGridlines(false);
		$filename="rekapkeluarga".$this->session->userdata('userName').date('YmdHis').".xls";
		
		
		if(ob_get_length() > 0) {ob_end_clean();}
		
		// Redirect output to a client’s web browser (Excel5)
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=\"".$filename."\"");
		header("Cache-Control: max-age=0");

		// Save Excel 2007 file
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		//$objWriter->save(str_replace('.php', '.xls', __FILE__));
		$objWriter->save("php://output");
		exit;
	}
	function tampilrptkeluarga(){
		echo '<table class="table table-striped table-bordered">';
		echo '<thead>';
		echo '<tr>';
		echo '<th>No</th>';
		echo '<th>Provinsi</th>';
		echo '<th>Kabupaten/Kota</th>';
		echo '<th>Kecamatan</th>';
		echo '<th>Kelurahan</th>';
		echo '<th>Nama Orangtua</th>';
		echo '<th>BKB</th>';
		echo '<th>KMS</th>';
		echo '<th>Posyandu</th>';
		echo '<th>Nama Anak</th>';
		echo '<th>Tanggal Lahir</th>';
		echo '<th>Umur (bulan)</th>';
		echo '<th>Status</th>';		
		echo '</tr>';
		echo '</thead>';
		
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		
		
		
		$sql="SELECT a.id,a.name,a.province_id,a.city_id,a.kecamatan_id,a.kelurahan_id,
		c.name provinsi,d.name kota,e.name kecamatan,f.name kelurahan,
		b.name namaanak,DATE_FORMAT(b.birthdate,'%d-%m-%Y') tgllahir,
		TIMESTAMPDIFF(MONTH, birthdate, now() ) umur,g.umur umurkka,
		CASE WHEN g.status='1' THEN 'Sesuai' WHEN g.status is null AND g.umur IS NOT NULL THEN 'Tidak Sesuai' ELSE '' END status,
		h.namakelompok,iskms kms,isposyandu posyandu 		
		FROM users a LEFT JOIN children b ON a.id=b.user_id
		LEFT JOIN province c ON a.province_id=c.id
		LEFT JOIN city d ON a.city_id=d.id
		LEFT JOIN district e ON a.kecamatan_id=e.id
		LEFT JOIN subdistrict f ON a.kelurahan_id=f.id
		LEFT JOIN kka_v g ON b.id=g.children_id 
		LEFT JOIN bkb_alamat_detail h ON a.bkb=h.id
		WHERE 1 AND children_id IS NOT NULL $sql2";
		//echo $sql;
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$n++;
			echo '<tr>';
			echo '<td>'.$n.'</td>';
			echo '<td>'.$rw->provinsi.'</td>';
			echo '<td>'.$rw->kota.'</td>';
			echo '<td>'.$rw->kecamatan.'</td>';
			echo '<td>'.$rw->kelurahan.'</td>';
			echo '<td>'.$rw->name.'</td>';
			echo '<td>'.$rw->namakelompok.'</td>';
			echo '<td>'.$rw->kms.'</td>';
			echo '<td>'.$rw->posyandu.'</td>';
			echo '<td>'.$rw->namaanak.'</td>';
			echo '<td>'.$rw->tgllahir.'</td>';
			echo '<td>'.$rw->umur.'</td>';
			echo '<td>'.$rw->status.'</td>';
			echo '</tr>';
		}
		echo '</table>';
	}
	function xlsrptbalita(){
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$tgl1=$this->input->post('tgl1');
		$tgl2=$this->input->post('tgl2');
		$nama=$this->input->post('nama');
		$nik=$this->input->post('nik');
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		if ($nama!='') $sql2.=" AND b.name LIKE '%$nama%'";
		if ($nik!='') $sql2.=" AND b.nik_anak LIKE '%$nik%'";
		
		
		
		$sql="SELECT 
			b.nik_anak,
			b.name namaanak,
			b.jenis_kelamin,
			DATE_FORMAT(b.birthdate, '%d-%m-%Y') tgllahir,
			TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) umur,
			DATE_FORMAT(tgl_pengukuran,'%d-%m-%Y') tglukur,
			berat,
			tinggi,ROUND(berat/(tinggi/100),2) bbtb,
			ROUND(tinggi-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi'),2) tbstd,
			ROUND(berat-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='berat'),2) bstd
		FROM
			users a 
			LEFT JOIN children b ON a.id = b.user_id
			LEFT JOIN province c ON a.province_id = c.id
			LEFT JOIN city d ON a.city_id = d.id
			LEFT JOIN district e ON a.kecamatan_id = e.id
			LEFT JOIN subdistrict f ON a.kelurahan_id = f.id
			JOIN children_ppa g ON g.children_id = b.id
		WHERE tgl_pengukuran BETWEEN '".$this->ReferensiModel->DMYtoYMD($tgl1)."' AND '".$this->ReferensiModel->DMYtoYMD($tgl2)."' $sql2";
		
		
		require_once 'assets/plugins/phpxls1.8/Classes/PHPExcel.php';
		$objPHPExcel = PHPExcel_IOFactory::load('assets/templates/rptbalita.xlsx');
		
		// style
		require_once 'assets/plugins/style.php';
		
		$objPHPExcel->getActiveSheet()->setCellValue('B6', $judul);
		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'Provinsi : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM province WHERE id='$prop'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A3', 'Kabupaten/Kota : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM city WHERE id='$kab'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A4', 'Kecamatan : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM district WHERE id='$kec'"));
		
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			
			$n++;
			$fr=$n+6;
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$fr, $n);	
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$fr, $rw->nik_anak, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$fr, $rw->namaanak, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$fr, $rw->jenis_kelamin, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$fr, $rw->tgllahir, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$fr, $rw->umur, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$fr, $rw->tglukur, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$fr, $rw->berat, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$fr, $rw->tinggi, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$fr, $rw->bstd, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$fr, $rw->tbstd, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$fr, $rw->bbtb, PHPExcel_Cell_DataType::TYPE_STRING);
		}
		$objPHPExcel->getActiveSheet()->getStyle('A7:L'.$fr)->applyFromArray($styleArray4);
		
		$objPHPExcel->getActiveSheet()->setShowGridlines(false);
		$filename="rptbalita".$this->session->userdata('userName').date('YmdHis').".xls";
		
		
		if(ob_get_length() > 0) {ob_end_clean();}
		
		// Redirect output to a client’s web browser (Excel5)
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=\"".$filename."\"");
		header("Cache-Control: max-age=0");

		// Save Excel 2007 file
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		//$objWriter->save(str_replace('.php', '.xls', __FILE__));
		$objWriter->save("php://output");
		exit;
	}
	function xlsrptbalitadaftar(){
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$tgl1=$this->input->post('tgl1');
		$tgl2=$this->input->post('tgl2');
		$nama=$this->input->post('nama');
		$nik=$this->input->post('nik');
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		if ($nama!='') $sql2.=" AND b.name LIKE '%$nama%'";
		if ($nik!='') $sql2.=" AND b.nik_anak LIKE '%$nik%'";
		
		
		
		$sql="SELECT aa.* FROM (
SELECT 
    b.nik_anak,
    b.name namaanak,
    b.jenis_kelamin,
    DATE_FORMAT(b.birthdate, '%d-%m-%Y') tgllahir,
    TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) umur,
    c.name provinsi,d.name kota,e.name kecamatan,f.name kelurahan,
    berat,
    tinggi,
    ROUND(berat/(tinggi/100),2) bbtb,
    (SELECT CASE WHEN berat >=MAX(p1sd) THEN 'Lebih' WHEN berat BETWEEN MAX(2sd) AND MAX(p1sd) THEN 'Normal' WHEN berat BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Kurang' WHEN berat < MAX(3sd) THEN 'Sangat Kurang'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Berat') bstdnote,
    ROUND(tinggi-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi'),2) tbstd,
    (SELECT CASE WHEN tinggi >=MAX(p3sd) THEN 'Tinggi' WHEN tinggi BETWEEN MAX(2sd) AND MAX(p3sd) THEN 'Normal' WHEN tinggi BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Pendek' WHEN tinggi < MAX(3sd) THEN 'Sangat Pendek'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi') tbstdnote,
    ROUND(berat-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='berat'),2) bstd,
    (SELECT CASE WHEN berat/(tinggi/100) >=MAX(p3sd) THEN 'Obesitas' WHEN berat/(tinggi/100) BETWEEN MAX(p2sd) AND MAX(p3sd) THEN 'Gizi lebih' WHEN berat/(tinggi/100) BETWEEN MAX(p1sd) AND MAX(p2sd) THEN 'Risiko gizi lebih' WHEN berat/(tinggi/100) BETWEEN MAX(2sd) AND MAX(p1sd) THEN 'Normal' WHEN berat/(tinggi/100) BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Gizi kurang' WHEN berat/(tinggi/100)< MAX(3sd) THEN 'Gizi buruk'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Indeks Masa') imnote
    FROM
    users a 
    JOIN children b ON a.id = b.user_id
	LEFT JOIN province c ON a.province_id = c.id
	LEFT JOIN city d ON a.city_id = d.id
	LEFT JOIN district e ON a.kecamatan_id = e.id
	LEFT JOIN subdistrict f ON a.kelurahan_id = f.id
    JOIN ppa_v g ON g.children_id = b.id WHERE 1 $sql2 ) aa WHERE bstdnote='".$this->input->post('jenis')."' OR tbstdnote='".$this->input->post('jenis')."' OR imnote='".$this->input->post('jenis')."'";
		
		
		require_once 'assets/plugins/phpxls1.8/Classes/PHPExcel.php';
		$objPHPExcel = PHPExcel_IOFactory::load('assets/templates/rptbalitadaftar.xlsx');
		
		// style
		require_once 'assets/plugins/style.php';
		
		$objPHPExcel->getActiveSheet()->setCellValue('B6', $judul);
		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'Provinsi : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM province WHERE id='$prop'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A3', 'Kabupaten/Kota : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM city WHERE id='$kab'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A4', 'Kecamatan : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM district WHERE id='$kec'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A5', 'Jenis : '.$this->input->post('jenis'));
		
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			
			$n++;
			$fr=$n+8;
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$fr, $n);	
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$fr, $rw->nik_anak, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$fr, $rw->namaanak, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$fr, $rw->jenis_kelamin, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$fr, $rw->tgllahir, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$fr, $rw->umur, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$fr, $rw->provinsi, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$fr, $rw->kota, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$fr, $rw->kecamatan, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$fr, $rw->kelurahan, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$fr, $rw->berat, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$fr, $rw->tinggi, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$fr, $rw->bstd, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$fr, $rw->bstdnote, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$fr, $rw->tbstd, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('P'.$fr, $rw->tbstdnote, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$fr, $rw->bbtb, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$fr, $rw->imnote, PHPExcel_Cell_DataType::TYPE_STRING);
		}
		$objPHPExcel->getActiveSheet()->getStyle('A7:R'.$fr)->applyFromArray($styleArray4);
		
		$objPHPExcel->getActiveSheet()->setShowGridlines(false);
		$filename="rptbalitadaftar".$this->session->userdata('userName').date('YmdHis').".xls";
		
		
		if(ob_get_length() > 0) {ob_end_clean();}
		
		// Redirect output to a client’s web browser (Excel5)
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=\"".$filename."\"");
		header("Cache-Control: max-age=0");

		// Save Excel 2007 file
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		//$objWriter->save(str_replace('.php', '.xls', __FILE__));
		$objWriter->save("php://output");
		exit;
	}
	function xlsrptbalitarekap(){
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$tgl1=$this->input->post('tgl1');
		$tgl2=$this->input->post('tgl2');
		
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		
		if ($prop=='') {
			$jdl="Provinsi";
			$grp="provinsi";
		}
		if ($prop!='' && $kab=='') {
			$jdl="Kab/Kota";
			$grp="kota";
		}
		if ($prop!='' && $kab!='' && $kec=='') {
			$jdl="Kecamatan";
			$grp="kecamatan";
		}
		if ($prop!='' && $kab!='' && $kec!='' && $kel=='') {
			$jdl="Kelurahan";
			$grp="kelurahan";
		}
		if ($prop!='' && $kab!='' && $kec!='' && $kel!='') {
			$jdl="Kelurahan";
			$grp="kelurahan";
		}
		
		
		$sql="SELECT $grp judul,
		SUM(CASE WHEN bstdnote='Lebih' THEN 1 ELSE 0 END) jmlb1,
		SUM(CASE WHEN bstdnote='Berat Normal' THEN 1 ELSE 0 END) jmlb2,
		SUM(CASE WHEN bstdnote='Kurang' THEN 1 ELSE 0 END) jmlb3,
		SUM(CASE WHEN bstdnote='Sangat Kurang' THEN 1 ELSE 0 END) jmlb4,
		SUM(CASE WHEN tbstdnote='Tinggi' THEN 1 ELSE 0 END) jmlt1,
		SUM(CASE WHEN tbstdnote='Tinggi Normal' THEN 1 ELSE 0 END) jmlt2,
		SUM(CASE WHEN tbstdnote='Pendek' THEN 1 ELSE 0 END) jmlt3,
		SUM(CASE WHEN tbstdnote='Sangat Pendek' THEN 1 ELSE 0 END) jmlt4,
		SUM(CASE WHEN imnote='Obesitas' THEN 1 ELSE 0 END) jmltb1,
		SUM(CASE WHEN imnote='Gizi Lebih' THEN 1 ELSE 0 END) jmltb2,
		SUM(CASE WHEN imnote='Risiko Gizi Lebih' THEN 1 ELSE 0 END) jmltb3,
		SUM(CASE WHEN imnote='Gizi Baik' THEN 1 ELSE 0 END) jmltb4,		
		SUM(CASE WHEN imnote='Gizi Kurang' THEN 1 ELSE 0 END) jmltb5,
		SUM(CASE WHEN imnote='Gizi Buruk' THEN 1 ELSE 0 END) jmltb6
		FROM (
SELECT 
    b.nik_anak,
    b.name namaanak,
    b.jenis_kelamin,
    DATE_FORMAT(b.birthdate, '%d-%m-%Y') tgllahir,
    TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) umur,
    c.name provinsi,d.name kota,e.name kecamatan,f.name kelurahan,
    berat,
    tinggi,
    ROUND(berat/(tinggi/100),2) bbtb,
    (SELECT CASE WHEN berat >=MAX(p1sd) THEN 'Lebih' WHEN berat BETWEEN MAX(2sd) AND MAX(p1sd) THEN 'Normal' WHEN berat BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Kurang' WHEN berat < MAX(3sd) THEN 'Sangat Kurang'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Berat') bstdnote,
    ROUND(tinggi-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi'),2) tbstd,
    (SELECT CASE WHEN tinggi >=MAX(p3sd) THEN 'Tinggi' WHEN tinggi BETWEEN MAX(2sd) AND MAX(p3sd) THEN 'Normal' WHEN tinggi BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Pendek' WHEN tinggi < MAX(3sd) THEN 'Sangat Pendek'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi') tbstdnote,
    ROUND(berat-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='berat'),2) bstd,
    (SELECT CASE WHEN berat/(tinggi/100) >=MAX(p3sd) THEN 'Obesitas' WHEN berat/(tinggi/100) BETWEEN MAX(p2sd) AND MAX(p3sd) THEN 'Gizi lebih' WHEN berat/(tinggi/100) BETWEEN MAX(p1sd) AND MAX(p2sd) THEN 'Risiko gizi lebih' WHEN berat/(tinggi/100) BETWEEN MAX(2sd) AND MAX(p1sd) THEN 'Normal' WHEN berat/(tinggi/100) BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Gizi kurang' WHEN berat/(tinggi/100)< MAX(3sd) THEN 'Gizi buruk'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Indeks Masa') imnote
    FROM
    users a 
    JOIN children b ON a.id = b.user_id
	LEFT JOIN province c ON a.province_id = c.id
	LEFT JOIN city d ON a.city_id = d.id
	LEFT JOIN district e ON a.kecamatan_id = e.id
	LEFT JOIN subdistrict f ON a.kelurahan_id = f.id
    JOIN ppa_v g ON g.children_id = b.id WHERE 1 $sql2 ) aa GROUP BY $grp ORDER BY $grp";
		
		require_once 'assets/plugins/phpxls1.8/Classes/PHPExcel.php';
		$objPHPExcel = PHPExcel_IOFactory::load('assets/templates/rptbalitarekap.xlsx');
		
		// style
		require_once 'assets/plugins/style.php';
		
		$objPHPExcel->getActiveSheet()->setCellValue('B6', $jdl);
		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'Provinsi : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM province WHERE id='$prop'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A3', 'Kabupaten/Kota : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM city WHERE id='$kab'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A4', 'Kecamatan : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM district WHERE id='$kec'"));
		
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			
			$n++;
			$fr=$n+7;
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$fr, $n);	
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$fr, $rw->judul, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValue('C'.$fr, $rw->jmlb1);
			$objPHPExcel->getActiveSheet()->setCellValue('D'.$fr, $rw->jmlb2);
			$objPHPExcel->getActiveSheet()->setCellValue('E'.$fr, $rw->jmlb3);
			$objPHPExcel->getActiveSheet()->setCellValue('F'.$fr, $rw->jmlb4);
			$objPHPExcel->getActiveSheet()->setCellValue('G'.$fr, $rw->jmlt1);
			$objPHPExcel->getActiveSheet()->setCellValue('H'.$fr, $rw->jmlt2);
			$objPHPExcel->getActiveSheet()->setCellValue('I'.$fr, $rw->jmlt3);
			$objPHPExcel->getActiveSheet()->setCellValue('J'.$fr, $rw->jmlt4);
			$objPHPExcel->getActiveSheet()->setCellValue('K'.$fr, $rw->jmltb1);
			$objPHPExcel->getActiveSheet()->setCellValue('L'.$fr, $rw->jmltb2);
			$objPHPExcel->getActiveSheet()->setCellValue('M'.$fr, $rw->jmltb3);
			$objPHPExcel->getActiveSheet()->setCellValue('N'.$fr, $rw->jmltb4);
			$objPHPExcel->getActiveSheet()->setCellValue('O'.$fr, $rw->jmltb5);
			$objPHPExcel->getActiveSheet()->setCellValue('P'.$fr, $rw->jmltb6);
			
		}
		$objPHPExcel->getActiveSheet()->getStyle('A7:P'.$fr)->applyFromArray($styleArray4);
		
		$objPHPExcel->getActiveSheet()->setShowGridlines(false);
		$filename="rptbalitarekap".$this->session->userdata('userName').date('YmdHis').".xls";
		
		
		if(ob_get_length() > 0) {ob_end_clean();}
		
		// Redirect output to a client’s web browser (Excel5)
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=\"".$filename."\"");
		header("Cache-Control: max-age=0");

		// Save Excel 2007 file
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		//$objWriter->save(str_replace('.php', '.xls', __FILE__));
		$objWriter->save("php://output");
		exit;
	}
	function tampilrptbalita(){
		echo '<table class="table table-striped table-bordered">';
		echo '<thead>';
		echo '<tr>';
		echo '<th>No</th>';
		echo '<th>NIK</th>';
		echo '<th>Nama Anak</th>';
		echo '<th>JK</th>';
		echo '<th>Tanggal Lahir</th>';
		echo '<th>Umur</th>';
		echo '<th>Waktu Ukur</th>';
		echo '<th>BB (Kg)</th>';
		echo '<th>TB (Cm)</th>';
		echo '<th>BB/U</th>';
		echo '<th>TB/U</th>';
		echo '<th>BB/TB</th>';
		echo '</tr>';
		echo '</thead>';
		
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$tgl1=$this->input->post('tgl1');
		$tgl2=$this->input->post('tgl2');
		$nama=$this->input->post('nama');
		$nik=$this->input->post('nik');
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		if ($nama!='') $sql2.=" AND b.name LIKE '%$nama%'";
		if ($nik!='') $sql2.=" AND b.nik_anak LIKE '%$nik%'";
		
		
		
		$sql="SELECT 
    b.nik_anak,
    b.name namaanak,
    b.jenis_kelamin,
    DATE_FORMAT(b.birthdate, '%d-%m-%Y') tgllahir,
    TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) umur,
    DATE_FORMAT(tgl_pengukuran,'%d-%m-%Y') tglukur,
    berat,
    tinggi,ROUND(berat/(tinggi/100),2) bbtb,
    ROUND(tinggi-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi'),2) tbstd,
    ROUND(berat-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='berat'),2) bstd
FROM
    users a 
    LEFT JOIN children b ON a.id = b.user_id
	LEFT JOIN province c ON a.province_id = c.id
	LEFT JOIN city d ON a.city_id = d.id
	LEFT JOIN district e ON a.kecamatan_id = e.id
	LEFT JOIN subdistrict f ON a.kelurahan_id = f.id
    JOIN children_ppa g ON g.children_id = b.id
WHERE tgl_pengukuran BETWEEN '".$this->ReferensiModel->DMYtoYMD($tgl1)."' AND '".$this->ReferensiModel->DMYtoYMD($tgl2)."' $sql2";
		
		//echo $sql;
		
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$n++;
			echo '<tr>';
			echo '<td>'.$n.'</td>';
			echo '<td>'.$rw->nik_anak.'</td>';
			echo '<td>'.$rw->namaanak.'</td>';
			echo '<td>'.$rw->jenis_kelamin.'</td>';
			echo '<td>'.$rw->tgllahir.'</td>';
			echo '<td>'.$rw->umur.'</td>';
			echo '<td>'.$rw->tglukur.'</td>';
			echo '<td>'.$rw->berat.'</td>';
			echo '<td>'.$rw->tinggi.'</td>';
			echo '<td>'.$rw->bstd.'</td>';
			echo '<td>'.$rw->tbstd.'</td>';
			echo '<td>'.$rw->bbtb.'</td>';
			echo '</tr>';
		}
		echo '</table>';
	}
	function tampilrptbalitadaftar(){
		echo '<table class="table table-striped table-bordered">';
		echo '<thead>';
		echo '<tr>';
		echo '<th rowspan="2">No</th>';
		echo '<th rowspan="2">NIK</th>';
		echo '<th rowspan="2">Nama Anak</th>';
		echo '<th rowspan="2">JK</th>';
		echo '<th rowspan="2">Tanggal Lahir</th>';
		echo '<th rowspan="2">Umur</th>';
		echo '<th rowspan="2">Prov</th>';
		echo '<th rowspan="2">Kab/Kota</th>';
		echo '<th rowspan="2">Kecamatan</th>';
		echo '<th rowspan="2">Keluarahan</th>';
		echo '<th rowspan="2">BB (Kg)</th>';
		echo '<th rowspan="2">TB (Cm)</th>';
		echo '<th colspan="2" style="text-align:center">BB/U</th>';
		echo '<th colspan="2" style="text-align:center">TB/U</th>';
		echo '<th colspan="2" style="text-align:center">BB/TB</th>';
		echo '</tr>';
		echo '<tr>';
		echo '<th>Nilai</th>';
		echo '<th>Status</th>';
		echo '<th>Nilai</th>';
		echo '<th>Status</th>';
		echo '<th>Nilai</th>';
		echo '<th>Status</th>';
		echo '</tr>';
		echo '</thead>';
		
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$tgl1=$this->input->post('tgl1');
		$tgl2=$this->input->post('tgl2');
		$nama=$this->input->post('nama');
		$nik=$this->input->post('nik');
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		if ($nama!='') $sql2.=" AND b.name LIKE '%$nama%'";
		if ($nik!='') $sql2.=" AND b.nik_anak LIKE '%$nik%'";
		
		
		
		$sql="SELECT aa.* FROM (
SELECT 
    b.nik_anak,
    b.name namaanak,
    b.jenis_kelamin,
    DATE_FORMAT(b.birthdate, '%d-%m-%Y') tgllahir,
    TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) umur,
    c.name provinsi,d.name kota,e.name kecamatan,f.name kelurahan,
    berat,
    tinggi,
    ROUND(berat/(tinggi/100),2) bbtb,
    (SELECT CASE WHEN berat >=MAX(p1sd) THEN 'Lebih' WHEN berat BETWEEN MAX(2sd) AND MAX(p1sd) THEN 'Berat Normal' WHEN berat BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Kurang' WHEN berat < MAX(3sd) THEN 'Sangat Kurang'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Berat') bstdnote,
    ROUND(tinggi-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi'),2) tbstd,
    (SELECT CASE WHEN tinggi >=MAX(p3sd) THEN 'Tinggi' WHEN tinggi BETWEEN MAX(2sd) AND MAX(p3sd) THEN 'Tinggi Normal' WHEN tinggi BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Pendek' WHEN tinggi < MAX(3sd) THEN 'Sangat Pendek'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi') tbstdnote,
    ROUND(berat-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='berat'),2) bstd,
    (SELECT CASE WHEN berat/(tinggi/100) >=MAX(p3sd) THEN 'Obesitas' WHEN berat/(tinggi/100) BETWEEN MAX(p2sd) AND MAX(p3sd) THEN 'Gizi lebih' WHEN berat/(tinggi/100) BETWEEN MAX(p1sd) AND MAX(p2sd) THEN 'Risiko gizi lebih' WHEN berat/(tinggi/100) BETWEEN MAX(2sd) AND MAX(p1sd) THEN 'Normal' WHEN berat/(tinggi/100) BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Gizi kurang' WHEN berat/(tinggi/100)< MAX(3sd) THEN 'Gizi buruk'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Indeks Masa') imnote
    FROM
    users a 
    JOIN children b ON a.id = b.user_id
	LEFT JOIN province c ON a.province_id = c.id
	LEFT JOIN city d ON a.city_id = d.id
	LEFT JOIN district e ON a.kecamatan_id = e.id
	LEFT JOIN subdistrict f ON a.kelurahan_id = f.id
    JOIN ppa_v g ON g.children_id = b.id WHERE 1 $sql2 ) aa WHERE bstdnote='".$this->input->post('jenis')."' OR tbstdnote='".$this->input->post('jenis')."' OR imnote='".$this->input->post('jenis')."'";
		
		//echo $sql;
		
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$n++;
			echo '<tr>';
			echo '<td>'.$n.'</td>';
			echo '<td>'.$rw->nik_anak.'</td>';
			echo '<td>'.$rw->namaanak.'</td>';
			echo '<td>'.$rw->jenis_kelamin.'</td>';
			echo '<td>'.$rw->tgllahir.'</td>';
			echo '<td>'.$rw->umur.'</td>';
			echo '<td>'.$rw->provinsi.'</td>';
			echo '<td>'.$rw->kota.'</td>';
			echo '<td>'.$rw->kecamatan.'</td>';
			echo '<td>'.$rw->kelurahan.'</td>';
			echo '<td>'.$rw->berat.'</td>';
			echo '<td>'.$rw->tinggi.'</td>';
			echo '<td>'.$rw->bstd.'</td>';
			echo '<td>'.$rw->bstdnote.'</td>';			
			echo '<td>'.$rw->tbstd.'</td>';
			echo '<td>'.$rw->tbstdnote.'</td>';
			echo '<td>'.$rw->bbtb.'</td>';
			echo '<td>'.$rw->imnote.'</td>';
			echo '</tr>';
		}
		echo '</table>';
	}
	function tampilrptbalitarekap(){
		
		
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$tgl1=$this->input->post('tgl1');
		$tgl2=$this->input->post('tgl2');
		
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		
		if ($prop=='') {
			$jdl="Provinsi";
			$grp="provinsi";
		}
		if ($prop!='' && $kab=='') {
			$jdl="Kab/Kota";
			$grp="kota";
		}
		if ($prop!='' && $kab!='' && $kec=='') {
			$jdl="Kecamatan";
			$grp="kecamatan";
		}
		if ($prop!='' && $kab!='' && $kec!='' && $kel=='') {
			$jdl="Kelurahan";
			$grp="kelurahan";
		}
		if ($prop!='' && $kab!='' && $kec!='' && $kel!='') {
			$jdl="Kelurahan";
			$grp="kelurahan";
		}
		
		echo '<table class="table table-striped table-bordered">';
		echo '<thead>';
		echo '<tr>';
		echo '<th rowspan="2">No</th>';
		echo '<th rowspan="2">'.$jdl.'</th>';
		echo '<th colspan="4" style="text-align:center">BB/U</th>';
		echo '<th colspan="4" style="text-align:center">TB/U</th>';
		echo '<th colspan="6" style="text-align:center">BB/TB</th>';
		echo '</tr>';
		echo '<tr>';
		echo '<th>Lebih</th>';
		echo '<th>Normal</th>';
		echo '<th>Kurang</th>';
		echo '<th>Sangat Kurang</th>';
		echo '<th>Tinggi</th>';
		echo '<th>Normal</th>';
		echo '<th>Pendek</th>';
		echo '<th>Sangat Pendek</th>';
		echo '<th>Obesitas</th>';
		echo '<th>Gizi Lebih</th>';
		echo '<th>Risiko Gizi Lebih</th>';
		echo '<th>Gizi Baik</th>';
		echo '<th>Gizi Kurang</th>';
		echo '<th>Gizi Buruk</th>';
		echo '</tr>';
		echo '</thead>';
		
		$sql="SELECT $grp judul,
		SUM(CASE WHEN bstdnote='Lebih' THEN 1 ELSE 0 END) jmlb1,
		SUM(CASE WHEN bstdnote='Berat Normal' THEN 1 ELSE 0 END) jmlb2,
		SUM(CASE WHEN bstdnote='Kurang' THEN 1 ELSE 0 END) jmlb3,
		SUM(CASE WHEN bstdnote='Sangat Kurang' THEN 1 ELSE 0 END) jmlb4,
		SUM(CASE WHEN tbstdnote='Tinggi' THEN 1 ELSE 0 END) jmlt1,
		SUM(CASE WHEN tbstdnote='Tinggi Normal' THEN 1 ELSE 0 END) jmlt2,
		SUM(CASE WHEN tbstdnote='Pendek' THEN 1 ELSE 0 END) jmlt3,
		SUM(CASE WHEN tbstdnote='Sangat Pendek' THEN 1 ELSE 0 END) jmlt4,
		SUM(CASE WHEN imnote='Obesitas' THEN 1 ELSE 0 END) jmltb1,
		SUM(CASE WHEN imnote='Gizi Lebih' THEN 1 ELSE 0 END) jmltb2,
		SUM(CASE WHEN imnote='Risiko Gizi Lebih' THEN 1 ELSE 0 END) jmltb3,
		SUM(CASE WHEN imnote='Gizi Baik' THEN 1 ELSE 0 END) jmltb4,		
		SUM(CASE WHEN imnote='Gizi Kurang' THEN 1 ELSE 0 END) jmltb5,
		SUM(CASE WHEN imnote='Gizi Buruk' THEN 1 ELSE 0 END) jmltb6
		FROM (
SELECT 
    b.nik_anak,
    b.name namaanak,
    b.jenis_kelamin,
    DATE_FORMAT(b.birthdate, '%d-%m-%Y') tgllahir,
    TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) umur,
    c.name provinsi,d.name kota,e.name kecamatan,f.name kelurahan,
    berat,
    tinggi,
    ROUND(berat/(tinggi/100),2) bbtb,
    (SELECT CASE WHEN berat >=MAX(p1sd) THEN 'Lebih' WHEN berat BETWEEN MAX(2sd) AND MAX(p1sd) THEN 'Normal' WHEN berat BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Kurang' WHEN berat < MAX(3sd) THEN 'Sangat Kurang'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Berat') bstdnote,
    ROUND(tinggi-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi'),2) tbstd,
    (SELECT CASE WHEN tinggi >=MAX(p3sd) THEN 'Tinggi' WHEN tinggi BETWEEN MAX(2sd) AND MAX(p3sd) THEN 'Normal' WHEN tinggi BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Pendek' WHEN tinggi < MAX(3sd) THEN 'Sangat Pendek'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Tinggi') tbstdnote,
    ROUND(berat-(SELECT MAX(median) std FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='berat'),2) bstd,
    (SELECT CASE WHEN berat/(tinggi/100) >=MAX(p3sd) THEN 'Obesitas' WHEN berat/(tinggi/100) BETWEEN MAX(p2sd) AND MAX(p3sd) THEN 'Gizi lebih' WHEN berat/(tinggi/100) BETWEEN MAX(p1sd) AND MAX(p2sd) THEN 'Risiko gizi lebih' WHEN berat/(tinggi/100) BETWEEN MAX(2sd) AND MAX(p1sd) THEN 'Normal' WHEN berat/(tinggi/100) BETWEEN MAX(3sd) AND MAX(2sd) THEN 'Gizi kurang' WHEN berat/(tinggi/100)< MAX(3sd) THEN 'Gizi buruk'  END FROM standar_antropometri WHERE jkel=b.jenis_kelamin AND umur=TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) AND jenis='Indeks Masa') imnote
    FROM
    users a 
    JOIN children b ON a.id = b.user_id
	LEFT JOIN province c ON a.province_id = c.id
	LEFT JOIN city d ON a.city_id = d.id
	LEFT JOIN district e ON a.kecamatan_id = e.id
	LEFT JOIN subdistrict f ON a.kelurahan_id = f.id
    JOIN ppa_v g ON g.children_id = b.id WHERE 1 $sql2 ) aa GROUP BY $grp ORDER BY $grp";
		
		//echo $sql;
		
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$n++;
			echo '<tr>';
			echo '<td>'.$n.'</td>';
			echo '<td>'.$rw->judul.'</td>';
			echo '<td>'.$rw->jmlb1.'</td>';
			echo '<td>'.$rw->jmlb2.'</td>';
			echo '<td>'.$rw->jmlb3.'</td>';
			echo '<td>'.$rw->jmlb4.'</td>';
			echo '<td>'.$rw->jmlt1.'</td>';
			echo '<td>'.$rw->jmlt2.'</td>';
			echo '<td>'.$rw->jmlt3.'</td>';
			echo '<td>'.$rw->jmlt4.'</td>';
			echo '<td>'.$rw->jmltb1.'</td>';
			echo '<td>'.$rw->jmltb2.'</td>';
			echo '<td>'.$rw->jmltb3.'</td>';
			echo '<td>'.$rw->jmltb4.'</td>';
			echo '<td>'.$rw->jmltb5.'</td>';
			echo '<td>'.$rw->jmltb6.'</td>';
			echo '</tr>';
		}
		echo '</table>';
	}
	function xlsrptuser(){
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$tgl1=$this->input->post('tgl1');
		$tgl2=$this->input->post('tgl2');
		$nama=$this->input->post('nama');
		$nik=$this->input->post('nik');
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		if ($nama!='') $sql2.=" AND b.name LIKE '%$nama%'";
		if ($nik!='') $sql2.=" AND b.nik_anak LIKE '%$nik%'";
		if ($tgl1!='') $sql2.=" AND DATE_FORMAT(a.created_at,'%Y-%m-%d') BETWEEN '".$this->ReferensiModel->DMYtoYMD($tgl1)."' AND '".$this->ReferensiModel->DMYtoYMD($tgl2)."'";
		
		$sql="SELECT a.*,b.name provinsi,DATE_FORMAT(a.created_at,'%d-%m-%Y %H:%i:%s') tglregister,DATE_FORMAT(a.last_login_date,'%d-%m-%Y %H:%i:%s') logindate FROM users a JOIN province b ON a.province_id=b.id
			WHERE 1 $sql2";
		
		require_once 'assets/plugins/phpxls1.8/Classes/PHPExcel.php';
		$objPHPExcel = PHPExcel_IOFactory::load('assets/templates/rptbalita.xlsx');
		
		// style
		require_once 'assets/plugins/style.php';
		
		$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Rekap User');
		$objPHPExcel->getActiveSheet()->setCellValue('A2', 'Provinsi : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM province WHERE id='$prop'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A3', 'Kabupaten/Kota : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM city WHERE id='$kab'"));
		$objPHPExcel->getActiveSheet()->setCellValue('A4', 'Kecamatan : '.$this->ReferensiModel->LoadSQL("SELECT name judul FROM district WHERE id='$kec'"));
		
		// header
		//No	Email 	Nama Lengkap		No HP 	Provinsi 	Tgl Register		Login Terakhir
		
		$objPHPExcel->getActiveSheet()->setCellValue('B6', 'Email');
		$objPHPExcel->getActiveSheet()->setCellValue('C6', 'Nama Lengkap');
		$objPHPExcel->getActiveSheet()->setCellValue('D6', 'No HP');
		$objPHPExcel->getActiveSheet()->setCellValue('E6', 'Provinsi');
		$objPHPExcel->getActiveSheet()->setCellValue('F6', 'Tgl Register');
		$objPHPExcel->getActiveSheet()->setCellValue('G6', 'Login Terakhir');
		$objPHPExcel->getActiveSheet()->setCellValue('H6', '');
		$objPHPExcel->getActiveSheet()->setCellValue('I6', '');
		$objPHPExcel->getActiveSheet()->setCellValue('J6', '');
		$objPHPExcel->getActiveSheet()->setCellValue('K6', '');
		$objPHPExcel->getActiveSheet()->setCellValue('L6', '');
		$objPHPExcel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($styleArray4);
		
		$n=0;$fr=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			
			$n++;
			$fr=$n+6;
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$fr, $n);	
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$fr, $rw->email, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$fr, $rw->name, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$fr, $rw->nohp, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$fr, $rw->provinsi, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$fr, $rw->tglregister, PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$fr, $rw->logindate, PHPExcel_Cell_DataType::TYPE_STRING);
		}
		$objPHPExcel->getActiveSheet()->getStyle('A7:G'.$fr)->applyFromArray($styleArray4);
		
		$objPHPExcel->getActiveSheet()->setShowGridlines(false);
		$filename="rptuser".$this->session->userdata('userName').date('YmdHis').".xls";
		
		
		if(ob_get_length() > 0) {ob_end_clean();}
		
		// Redirect output to a client’s web browser (Excel5)
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=\"".$filename."\"");
		header("Cache-Control: max-age=0");

		// Save Excel 2007 file
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		//$objWriter->save(str_replace('.php', '.xls', __FILE__));
		$objWriter->save("php://output");
		exit;
	}
	function tampilrptuser(){
		
		
		$prop=$this->input->post('prop');
		$kab=$this->input->post('kab');
		$kec=$this->input->post('kec');
		$kel=$this->input->post('kel');
		$tgl1=$this->input->post('tgl1');
		$tgl2=$this->input->post('tgl2');
		
		
		$sql2="";
		
		if ($prop!='') $sql2.=" AND a.province_id='$prop'";
		if ($kab!='') $sql2.=" AND a.city_id='$kab'";
		if ($kec!='') $sql2.=" AND a.kecamatan_id='$kec'";
		if ($kel!='') $sql2.=" AND a.kelurahan_id='$kel'";
		if ($tgl1!='') $sql2.=" AND DATE_FORMAT(a.created_at,'%Y-%m-%d') BETWEEN '".$this->ReferensiModel->DMYtoYMD($tgl1)."' AND '".$this->ReferensiModel->DMYtoYMD($tgl2)."'";
		
		
		echo '<table class="table table-striped table-bordered">';
		echo '<thead>';
		echo '<tr>';
		echo '<th scope="col">No</th><th scope="col">Email</th>
								<th scope="col">Nama Lengkap</th>	
								<th scope="col">No HP</th>
								<th scope="col">Provinsi</th>
								<th scope="col">Tgl Register</th>	
								<th scope="col">Login Terakhir</th>';
		echo '</tr>';
		echo '</thead>';
		
		$sql="SELECT a.*,b.name provinsi,DATE_FORMAT(a.created_at,'%d-%m-%Y %H:%i:%s') tglregister,DATE_FORMAT(a.last_login_date,'%d-%m-%Y %H:%i:%s') logindate FROM users a JOIN province b ON a.province_id=b.id
			WHERE 1 $sql2";
		$n=0;
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			$n++;
			echo '<tr>';
			echo '<td>'.$n.'</td>';
			echo '<td>'.$rw->email.'</td>';
			echo '<td>'.$rw->name.'</td>';
			echo '<td>'.$rw->nohp.'</td>';
			echo '<td>'.$rw->provinsi.'</td>';
			echo '<td>'.$rw->tglregister.'</td>';
			echo '<td>'.$rw->logindate.'</td>';
			echo '</tr>';
		}
		
		echo '</table>';
	}
	function show_main(){
		$data['judulpage']['title'] = 'Home';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/MainView',$data);
	}
	function rptkka(){
		$data['judulpage']['title'] = 'Report KKA';
		$data['action']='rptkka';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/ReportView',$data);
	}
	function rptkeluarga(){
		$data['judulpage']['title'] = 'Report Keluarga';
		$data['action']='rptkeluarga';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/ReportView',$data);
	}
	function rptkalender(){
		$data['judulpage']['title'] = 'Report Kalender Pengasuhan';
		$data['action']='rptkalender';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/ReportView',$data);
	}	
	function rptbalita(){
		$data['judulpage']['title'] = 'Report Pengukuran Balita';
		$data['action']='rptbalita';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/ReportView',$data);
	}
	function rptbalitadaftar(){
		$data['judulpage']['title'] = 'Daftar Balita Berdasarkan Status Gizi';
		$data['action']='rptbalitadaftar';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/ReportView',$data);
	}
	function rptbalitarekap(){
		$data['judulpage']['title'] = 'Rekap Balita Berdasarkan Status Gizi';
		$data['action']='rptbalitarekap';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/ReportView',$data);
	}
	function rptbalitanama(){
		$data['judulpage']['title'] = 'Rekap Nama';
		$data['action']='rptbalitanama';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/ReportView',$data);
	}
	function rptuser(){
		$data['judulpage']['title'] = 'Rekap User';
		$data['action']='rptuser';
		$this->load->view('admin/Header',$data);
		$this->load->view('admin/ReportView',$data);
	}
	
	
}
