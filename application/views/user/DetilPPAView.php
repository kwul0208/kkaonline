    <section class="section-wrap" style="padding-top:150px">
        <div class="container">
		<?php echo $this->session->flashdata('response'); ?>
          <div class="row card-row">
			<div class="col-lg-12">
				
				<div class="feature box-shadow hover-up hover-line text-left">
					<h3 class="box-title m-b-20"><?php echo $rw['name']; ?> ( <?php echo $umur; ?> Bulan)</h3>
				<div class="mt-8"><div class="mt-8">
					 <div class="tabs"> 
                    <ul class="tabs__list">
                      
                      <li class="tabs__item <?php if ($this->input->get('tab')=='') echo 'tabs__item--active'; ?>">
                        <a href="<?php echo base_url();?>user/detilppa?tab=&hid=<?php echo $this->input->get('hid'); ?>" class="tabs__url tabs__trigger">Pemantauan Pertumbuhan Anak</a>
                      </li>
                      <li class="tabs__item <?php if ($this->input->get('tab')=='chart') echo 'tabs__item--active'; ?>">
                        <a href="<?php echo base_url();?>user/detilppa?tab=chart&hid=<?php echo $this->input->get('hid'); ?>" class="tabs__url tabs__trigger">Grafik</a>
                      </li>
					  <li class="tabs__item <?php if ($this->input->get('tab')=='profil') echo 'tabs__item--active'; ?>">
                        <a href="<?php echo base_url();?>user/detilppa?tab=profil&hid=<?php echo $this->input->get('hid'); ?>" class="tabs__url tabs__trigger">Profil</a>
                      </li>
                    </ul> <!-- end tabs -->
                  </div>
                  <!-- tab content -->
				  <?php if ($this->input->get('tab')=='profil'){?>
                  <div class="tabs__content tabs__content-trigger">             
                    <div class="tabs__content-pane tabs__content-pane--active" id="tab-1">
                      <form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>user/updatekka">
							<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
							<input type="hidden" name="hid" value="<?php echo $this->input->get('hid'); ?>"/>
							<input type="hidden" name="kat" value="ppa"/>
							<div class="mt-8">
							<div class="row">
								<div class="col-lg-3 group">
									<label>Nama Lengkap</label>
									<input class="form-control" name="nama" id="nama" type="text" value="<?php echo $rw['name']; ?>" required=""> 
								</div>
								<div class="col-lg-3 group">
									<label>Tanggal Lahir</label>
									<input class="form-control datepicker" name="tgl" id="tgl" value="<?php echo $this->ReferensiModel->YMDtoDMY($rw['birthdate']); ?>" type="text" required=""> 
								</div>
								<div class="col-lg-2 group">
									<label>Jenis Kelamin</label>
									<?php
										$list=array("Pria","Perempuan");
										$jkel=$rw['jenis_kelamin'];
										$this->ReferensiModel->LoadList($list,$list,'jkel',$jkel,'class="form-control" required','');
									?>							
								</div>
								<div class="col-lg-2 group">
									<label>Berat Badan Lahir (Kg)</label>
									<input class="form-control numbers" name="berat" id="berat" type="text" value="<?php echo $rw['weight']; ?>" required=""> 
								</div>
								<div class="col-lg-3 group">
									<label>Panjang Badan Lahir (Cm)</label>
									<input class="form-control numbers" name="tinggi" id="tinggi" type="text" value="<?php echo $rw['height']; ?>" required=""> 
								</div>
								<div class="col-lg-3 group">
									<label>NIK Anak</label>
									<input class="form-control numbers" name="nik" id="nik" value="<?php echo $rw['nik_anak']; ?>"  required="" type="text"> 
								</div>
								<div class="col-lg-4 group">
									<label>Bina Keluarga Balita</label>
									<?php
										$sql="SELECT b.name Provinsi,c.name Kabupaten,d.name Kecamatan, e.name Kelurahan   FROM users a JOIN province b ON a.province_id=b.id JOIN city c ON a.city_id=c.id JOIN district d ON a.kecamatan_id=d.id JOIN subdistrict e ON e.id=a.kelurahan_id WHERE a.id='".$this->session->userdata('id')."'";
										$cn2=$this->db->query($sql);
										$rw2=$cn2->row_array();
										
										$prop=trim($rw2['Provinsi']);
										$kab=trim($rw2['Kabupaten']);
										$kec=trim($rw2['Kecamatan']);
										$kel=trim($rw2['Kelurahan']);
										
										$sql="SELECT id kode,NamaKelompok nilai FROM bkb_alamat_detail WHERE provinsi='$prop' AND kabupaten='$kab' AND kecamatan LIKE '%$kec%' AND kelurahan LIKE '%$kel%' ORDER BY namakelompok";
										
										echo $this->ReferensiModel->LoadListMaster($sql,'bkb',$rw['bkb'],'class="form-control select2"');
									?>
								</div>
							</div> 
							<div class="row">
								<div class="col-lg-3 group">
									<label>Ikut Posyandu ?</label>
									<?php
										$list=array("Ya","Tidak");
										$this->ReferensiModel->LoadList($list,$list,'ikut',$rw['isposyandu'],'class="form-control" required','');
									?>	
								</div>
								<div class="col-lg-4 group">
									<label>Posyandu</label>
									<input class="form-control" name="posyandu" id="posyandu" type="text" value="<?php echo $rw['posyandu']; ?>"> 
								</div>
								<div class="col-lg-2 group">
									<label>Nomor</label>
									<input class="form-control numbers" name="nomor" id="nomor" value="<?php echo $rw['nomor']; ?>" type="text"> 
								</div>
							</div>
							
							
							<div class="row">&nbsp;</div>					
								
							<button class="btn btn--lg btn--color btn--icon">
								<span>Simpan Perubahan</span>
								<i class="ui-arrow-right"></i>
							</button>
							<div class="row">&nbsp;</div>
							<div class="row">&nbsp;</div>
							<div class="row">&nbsp;</div>
							<div class="row">&nbsp;</div>
							<div class="row">&nbsp;</div>
							<div class="row">&nbsp;</div>
							<div class="row">&nbsp;</div>
						</form> 
                    </div>
                    
                  </div> 
				  <?php } ?>
				  <?php if ($this->input->get('tab')==''){
				  						
				  
				  ?>
                  <div class="tabs__content tabs__content-trigger">             
                    <div class="tabs__content-pane tabs__content-pane--active" id="tab-1">
						
						<a href="<?php echo base_url(); ?>user/tambahppa?childid=<?php echo $this->input->get('hid'); ?>" class="btn btn--lg btn--color btn--icon">
							<span>Tambah Data Pengukuran</span>
							<i class="ui-arrow-right"></i>
						</a>
						<br><br>
						<b>Data Berat Badan</b>
						<br>
						<table class="table table-responsive table-bordered table-striped ">
						<tr><th>No</th><th>Pengukuran Bulan</th><th>Tgl Pengukuran</th><th>Berat Badan (Kg)</th><th>Tinggi Badan (Cm)</th><th>Umur saat pengukuran (bulan)</th><th>Aksi</th></tr>
						<?php
							$n=0;
							$sql="SELECT hid,DATE_FORMAT(tgl_pengukuran,'%b-%y') bln,DATE_FORMAT(tgl_pengukuran,'%d-%m-%Y') tgl,berat,tinggi,
TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran ) umur FROM children_ppa a JOIN children c ON a.children_id=c.id WHERE children_id='".$rw['id']."' ORDER BY tgl_pengukuran DESC";
							$cn = $this->db->query($sql);
							foreach ($cn->result() as $rw){
								$n++;
								echo '<tr>';
								echo '<td>'.$n.'</td>';
								echo '<td>'.$rw->bln.'</td>';
								echo '<td>'.$rw->tgl.'</td>';
								echo '<td>'.$rw->berat.'</td>';
								echo '<td>'.$rw->tinggi.'</td>';
								echo '<td>'.$rw->umur.'</td>';
								echo '<td>';
								echo '<a href="'.base_url().'user/editppa?childid='.$this->input->get('hid').'&hid='.$rw->hid.'"><i class="ti-pencil" title="Rubah data"></i></a>';
								echo '<a href="" title="Hapus" class="delppa" data-hid="'.$rw->hid.'"><i class="ti-trash"></i></a>';
								echo '</td>';
								echo '</tr>';
								
							}
							
						?>
						</table>
						
                    </div>
                    
                  </div> 
				  <?php } ?>
				  <?php if ($this->input->get('tab')=='chart'){?>
				  <div class="tabs__content tabs__content-trigger">             
                    <div class="tabs__content-pane tabs__content-pane--active" id="tab-1">
						<a href="<?php echo base_url(); ?>user/detilppa?hid=<?php echo $this->input->get('hid'); ?>&tab=chart" class="pricing__button btn btn--lg btn--color"><span>BB/U</span></a> 
						<a href="<?php echo base_url(); ?>user/detilppa?hid=<?php echo $this->input->get('hid'); ?>&tab=chart&type=chart2" class="pricing__button btn btn--lg btn--alt-color"><span>TB/U 0-24 Bulan</span></a>
						<a href="<?php echo base_url(); ?>user/detilppa?hid=<?php echo $this->input->get('hid'); ?>&tab=chart&type=chart3" class="pricing__button btn btn--lg btn--alt-color"><span>TB/U 24-60 Bulan</span></a>
						<a href="<?php echo base_url(); ?>user/detilppa?hid=<?php echo $this->input->get('hid'); ?>&tab=chart&type=chart4" class="pricing__button btn btn--lg"><span>IM 0-24 Bulan</span></a>
						<a href="<?php echo base_url(); ?>user/detilppa?hid=<?php echo $this->input->get('hid'); ?>&tab=chart&type=chart5" class="pricing__button btn btn--lg"><span>IM 24-60 Bulan</span></a>
						
						
						<div id="container" class="table-responsive"></div>
					</div>
				  </div>
				  <style>
					#container {
					  width: 98%;
					  height: 600px;
					  margin: 0;
					  padding: 0;
    				}
					
				  </style>
				  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
				  <?php
				  if ($this->input->get('type')==''){
				  	//var_dump($rw);
				  	$umur="";$m3sd="";$m2sd="";$m1sd="";$median="";$p1sd="";$p2sd="";$p3sd="";$berat="";
				  	$sql="SELECT a.*,
					(SELECT berat FROM children_ppa aa JOIN children bb ON aa.children_id=bb.id WHERE children_id='".$rw['id']."' AND TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran)=a.umur) pengukuran
					FROM standar_antropometri a WHERE jkel='".$rw['jenis_kelamin']."' AND jenis='Berat' ORDER BY umur";
					
					$cn = $this->db->query($sql);
					foreach ($cn->result_array() as $rwa){
						$umur.=$rwa['umur'].",";
						$m3sd.=$rwa['3sd'].",";
						$m2sd.=$rwa['2sd'].",";
						$m1sd.=$rwa['1sd'].",";
						$median.=$rwa['median'].",";
						$p3sd.=$rwa['p3sd'].",";
						$p2sd.=$rwa['p2sd'].",";
						$p1sd.=$rwa['p1sd'].",";
						if ($rwa['pengukuran']!="") $berat.=$rwa['pengukuran'].","; else $berat.="null,";
						
					}
					
				  ?>
				  <script>
      
					var options = {
				  	colors: ["#FF1654", "#247BA0","#efdf18" ,"#1c18ef","#efdf18","#247BA0","#FF1654","#c118ef"],  
				  	series: [{
					  name: '-3 SD',
					  data: [<?php echo $m3sd; ?>]
					}, {
					  name: '-2 SD',
					  data: [<?php echo $m2sd; ?>]
					}, {
					  name: '-1 SD',
					  data: [<?php echo $m1sd; ?>]
					}, {
					  name: 'Median',
					  data: [<?php echo $median; ?>]
					}, {
					  name: '+1 SD',
					  data: [<?php echo $p1sd; ?>]
					}, {
					  name: '+2 SD',
					  data: [<?php echo $p2sd; ?>]
					}, {
					  name: '+3 SD',
					  data: [<?php echo $p3sd; ?>]
					}, {
					  name: 'Berat Badan',
					  data: [<?php echo $berat; ?>]
					}],
					  chart: {
					  height: 500,
					  type: 'line',
					  zoom: {
						enabled: false
					  },
					  animations: {
						enabled: false
					  }
					},
					markers: {
				    		
					  size: [0,0,0,0,0,0,0,4],
					  hover: {
						size: 10
					  }
					},
					stroke: {
					  width: [1,1,1,1,1,1,1,4],
					  curve: 'straight'
					},
					labels: [<?php echo $umur; ?>],
					title: {
					  text: 'Grafik Penilaian Status Gizi Berdasarkan Berat Badan / Umur (BB/U)'
					},
					yaxis: {
						 tickAmount: 16,
						 min:0,
						 max:32,
						axisTicks: {
							show: false
						},
						title: {
							text: 'Berat Badan (Kg)'
						  },
						  
					},
					grid: {
						
					  row: {
						colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5
					  },
					  column:{
						//colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5  
					  },
					  xaxis: {
							lines: {
								show: true
							}
						},   
						yaxis: {
							lines: {
								show: true
							}
						},  
					},
					xaxis: {
						 axisTicks: {
							show: false
					  	},
						title: {
							text: 'Umur (Bulan)'
						  },
						lines: {
						  show: true
						}
					},
					};

					var chart = new ApexCharts(document.querySelector("#container"), options);
					chart.render();
				  
				  
					</script>
				 
				  <?php } ?>
				  <?php
				  if ($this->input->get('type')=='chart2'){
				  	//var_dump($rw);
				  	$umur="";$m3sd="";$m2sd="";$m1sd="";$median="";$p1sd="";$p2sd="";$p3sd="";$berat="";
				  	$sql="SELECT a.*,
					(SELECT tinggi FROM children_ppa aa JOIN children bb ON aa.children_id=bb.id WHERE children_id='".$rw['id']."' AND TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran)=a.umur) pengukuran
					FROM standar_antropometri a WHERE jkel='".$rw['jenis_kelamin']."' AND jenis='Tinggi' AND umur<='24' AND cara='Telentang' ORDER BY umur";
					
					
					
					$cn = $this->db->query($sql);
					foreach ($cn->result_array() as $rwa){
						$umur.=$rwa['umur'].",";
						$m3sd.=$rwa['3sd'].",";
						$m2sd.=$rwa['2sd'].",";
						$m1sd.=$rwa['1sd'].",";
						$median.=$rwa['median'].",";
						$p3sd.=$rwa['p3sd'].",";
						$p2sd.=$rwa['p2sd'].",";
						$p1sd.=$rwa['p1sd'].",";
						if ($rwa['pengukuran']!="") $berat.=$rwa['pengukuran'].","; else $berat.="null,";
						
					}
					
				  ?>
				  <script>
      
					var options = {
				  	colors: ["#FF1654", "#247BA0","#efdf18" ,"#1c18ef","#efdf18","#247BA0","#FF1654","#c118ef"],  
				  	series: [{
					  name: '-3 SD',
					  data: [<?php echo $m3sd; ?>]
					}, {
					  name: '-2 SD',
					  data: [<?php echo $m2sd; ?>]
					}, {
					  name: '-1 SD',
					  data: [<?php echo $m1sd; ?>]
					}, {
					  name: 'Median',
					  data: [<?php echo $median; ?>]
					}, {
					  name: '+1 SD',
					  data: [<?php echo $p1sd; ?>]
					}, {
					  name: '+2 SD',
					  data: [<?php echo $p2sd; ?>]
					}, {
					  name: '+3 SD',
					  data: [<?php echo $p3sd; ?>]
					}, {
					  name: 'Panjang Badan',
					  data: [<?php echo $berat; ?>]
					}],
					  chart: {
					  height: 500,
					  type: 'line',
					  zoom: {
						enabled: false
					  },
					  animations: {
						enabled: false
					  }
					},
					markers: {
				    		
					  size: [0,0,0,0,0,0,0,4],
					  hover: {
						size: 10
					  }
					},
					stroke: {
					  width: [1,1,1,1,1,1,1,4],
					  curve: 'straight'
					},
					labels: [<?php echo $umur; ?>],
					title: {
					  text: 'Grafik Penilaian Status Gizi Berdasarkan Panjang Badan / Umur (PB/U) Umur 0-24 Bulan'
					},
					yaxis: {
						 tickAmount: 16,
						 min:35,
						 //max:95,
						axisTicks: {
							show: false
						},
						title: {
							text: 'Panjang Badan (Cm)'
						  },
						  
					},
					grid: {
						
					  row: {
						colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5
					  },
					  column:{
						//colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5  
					  },
					  xaxis: {
							lines: {
								show: true
							}
						},   
						yaxis: {
							lines: {
								show: true
							}
						},  
					},
					xaxis: {
						 axisTicks: {
							show: false
					  	},
						title: {
							text: 'Umur (Bulan)'
						  },
						lines: {
						  show: true
						}
					},
					};

					var chart = new ApexCharts(document.querySelector("#container"), options);
					chart.render();
				  
				  
					</script>
				 
				  <?php } ?>
				  <?php
				  if ($this->input->get('type')=='chart3'){
				  	//var_dump($rw);
				  	$umur="";$m3sd="";$m2sd="";$m1sd="";$median="";$p1sd="";$p2sd="";$p3sd="";$berat="";
				  	$sql="SELECT a.*,
					(SELECT tinggi FROM children_ppa aa JOIN children bb ON aa.children_id=bb.id WHERE children_id='".$rw['id']."' AND TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran)=a.umur) pengukuran
					FROM standar_antropometri a WHERE jkel='".$rw['jenis_kelamin']."' AND jenis='Tinggi' AND umur>='24' AND cara='Berdiri' ORDER BY umur";
					
					
					
					$cn = $this->db->query($sql);
					foreach ($cn->result_array() as $rwa){
						$umur.=$rwa['umur'].",";
						$m3sd.=$rwa['3sd'].",";
						$m2sd.=$rwa['2sd'].",";
						$m1sd.=$rwa['1sd'].",";
						$median.=$rwa['median'].",";
						$p3sd.=$rwa['p3sd'].",";
						$p2sd.=$rwa['p2sd'].",";
						$p1sd.=$rwa['p1sd'].",";
						if ($rwa['pengukuran']!="") $berat.=$rwa['pengukuran'].","; else $berat.="null,";
						
					}
					
				  ?>
				  <script>
      
					var options = {
				  	colors: ["#FF1654", "#247BA0","#efdf18" ,"#1c18ef","#efdf18","#247BA0","#FF1654","#c118ef"],  
				  	series: [{
					  name: '-3 SD',
					  data: [<?php echo $m3sd; ?>]
					}, {
					  name: '-2 SD',
					  data: [<?php echo $m2sd; ?>]
					}, {
					  name: '-1 SD',
					  data: [<?php echo $m1sd; ?>]
					}, {
					  name: 'Median',
					  data: [<?php echo $median; ?>]
					}, {
					  name: '+1 SD',
					  data: [<?php echo $p1sd; ?>]
					}, {
					  name: '+2 SD',
					  data: [<?php echo $p2sd; ?>]
					}, {
					  name: '+3 SD',
					  data: [<?php echo $p3sd; ?>]
					}, {
					  name: 'Panjang Badan',
					  data: [<?php echo $berat; ?>]
					}],
					  chart: {
					  height: 500,
					  type: 'line',
					  zoom: {
						enabled: false
					  },
					  animations: {
						enabled: false
					  }
					},
					markers: {
				    		
					  size: [0,0,0,0,0,0,0,4],
					  hover: {
						size: 10
					  }
					},
					stroke: {
					  width: [1,1,1,1,1,1,1,4],
					  curve: 'straight'
					},
					labels: [<?php echo $umur; ?>],
					title: {
					  text: 'Grafik Penilaian Status Gizi Berdasarkan Panjang Badan / Umur (PB/U) Umur 24-60 Bulan'
					},
					yaxis: {
						 tickAmount: 16,
						 //min:45,
						 //max:95,
						axisTicks: {
							show: false
						},
						title: {
							text: 'Panjang Badan (Cm)'
						  },
						  
					},
					grid: {
						
					  row: {
						colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5
					  },
					  column:{
						//colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5  
					  },
					  xaxis: {
							lines: {
								show: true
							}
						},   
						yaxis: {
							lines: {
								show: true
							}
						},  
					},
					xaxis: {
						 axisTicks: {
							show: false
					  	},
						title: {
							text: 'Umur (Bulan)'
						  },
						lines: {
						  show: true
						}
					},
					};

					var chart = new ApexCharts(document.querySelector("#container"), options);
					chart.render();
				  
				  
					</script>
				 
				  <?php } ?>
				  <?php
				  if ($this->input->get('type')=='chart4'){
				  	//var_dump($rw);
				  	$umur="";$m3sd="";$m2sd="";$m1sd="";$median="";$p1sd="";$p2sd="";$p3sd="";$berat="";
				  	$sql="SELECT a.*,
					(SELECT ROUND(berat/(tinggi/100),2) FROM children_ppa aa JOIN children bb ON aa.children_id=bb.id WHERE children_id='".$rw['id']."' AND TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran)=a.umur) pengukuran
					FROM standar_antropometri a WHERE jkel='".$rw['jenis_kelamin']."' AND jenis='Indeks Masa' AND umur<='24' AND cara='Telentang' ORDER BY umur";
					
					
					
					$cn = $this->db->query($sql);
					foreach ($cn->result_array() as $rwa){
						$umur.=$rwa['umur'].",";
						$m3sd.=$rwa['3sd'].",";
						$m2sd.=$rwa['2sd'].",";
						$m1sd.=$rwa['1sd'].",";
						$median.=$rwa['median'].",";
						$p3sd.=$rwa['p3sd'].",";
						$p2sd.=$rwa['p2sd'].",";
						$p1sd.=$rwa['p1sd'].",";
						if ($rwa['pengukuran']!="") $berat.=$rwa['pengukuran'].","; else $berat.="null,";
						
					}
					
				  ?>
				  <script>
      
					var options = {
				  	colors: ["#FF1654", "#247BA0","#efdf18" ,"#1c18ef","#efdf18","#247BA0","#FF1654","#c118ef"],  
				  	series: [{
					  name: '-3 SD',
					  data: [<?php echo $m3sd; ?>]
					}, {
					  name: '-2 SD',
					  data: [<?php echo $m2sd; ?>]
					}, {
					  name: '-1 SD',
					  data: [<?php echo $m1sd; ?>]
					}, {
					  name: 'Median',
					  data: [<?php echo $median; ?>]
					}, {
					  name: '+1 SD',
					  data: [<?php echo $p1sd; ?>]
					}, {
					  name: '+2 SD',
					  data: [<?php echo $p2sd; ?>]
					}, {
					  name: '+3 SD',
					  data: [<?php echo $p3sd; ?>]
					}, {
					  name: 'Indeks Massa',
					  data: [<?php echo $berat; ?>]
					}],
					  chart: {
					  height: 500,
					  type: 'line',
					  zoom: {
						enabled: false
					  },
					  animations: {
						enabled: false
					  }
					},
					markers: {
				    		
					  size: [0,0,0,0,0,0,0,4],
					  hover: {
						size: 10
					  }
					},
					stroke: {
					  width: [1,1,1,1,1,1,1,4],
					  curve: 'straight'
					},
					labels: [<?php echo $umur; ?>],
					title: {
					  text: 'Grafik Penilaian Status Gizi Berdasarkan Indeks Masa Umur 0-24 Bulan'
					},
					yaxis: {
						 tickAmount: 16,
						 //min:45,
						 //max:95,
						axisTicks: {
							show: false
						},
						title: {
							text: 'Indeks Massa Tubuh (IMT)'
						  },
						  
					},
					grid: {
						
					  row: {
						colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5
					  },
					  column:{
						//colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5  
					  },
					  xaxis: {
							lines: {
								show: true
							}
						},   
						yaxis: {
							lines: {
								show: true
							}
						},  
					},
					xaxis: {
						 axisTicks: {
							show: false
					  	},
						title: {
							text: 'Umur (Bulan)'
						  },
						lines: {
						  show: true
						}
					},
					};

					var chart = new ApexCharts(document.querySelector("#container"), options);
					chart.render();
				  
				  
					</script>				 
				  <?php } ?>
				  <?php
				  if ($this->input->get('type')=='chart5'){
				  	//var_dump($rw);
				  	$umur="";$m3sd="";$m2sd="";$m1sd="";$median="";$p1sd="";$p2sd="";$p3sd="";$berat="";
				  	$sql="SELECT a.*,
					(SELECT ROUND(berat/(tinggi/100),2) FROM children_ppa aa JOIN children bb ON aa.children_id=bb.id WHERE children_id='".$rw['id']."' AND TIMESTAMPDIFF(MONTH, birthdate, tgl_pengukuran)=a.umur) pengukuran
					FROM standar_antropometri a WHERE jkel='".$rw['jenis_kelamin']."' AND jenis='Indeks Masa' AND umur>='24' AND cara='Berdiri' ORDER BY umur";
					
					
					
					$cn = $this->db->query($sql);
					foreach ($cn->result_array() as $rwa){
						$umur.=$rwa['umur'].",";
						$m3sd.=$rwa['3sd'].",";
						$m2sd.=$rwa['2sd'].",";
						$m1sd.=$rwa['1sd'].",";
						$median.=$rwa['median'].",";
						$p3sd.=$rwa['p3sd'].",";
						$p2sd.=$rwa['p2sd'].",";
						$p1sd.=$rwa['p1sd'].",";
						if ($rwa['pengukuran']!="") $berat.=$rwa['pengukuran'].","; else $berat.="null,";
						
					}
					
				  ?>
				  <script>
      
					var options = {
				  	colors: ["#FF1654", "#247BA0","#efdf18" ,"#1c18ef","#efdf18","#247BA0","#FF1654","#c118ef"],  
				  	series: [{
					  name: '-3 SD',
					  data: [<?php echo $m3sd; ?>]
					}, {
					  name: '-2 SD',
					  data: [<?php echo $m2sd; ?>]
					}, {
					  name: '-1 SD',
					  data: [<?php echo $m1sd; ?>]
					}, {
					  name: 'Median',
					  data: [<?php echo $median; ?>]
					}, {
					  name: '+1 SD',
					  data: [<?php echo $p1sd; ?>]
					}, {
					  name: '+2 SD',
					  data: [<?php echo $p2sd; ?>]
					}, {
					  name: '+3 SD',
					  data: [<?php echo $p3sd; ?>]
					}, {
					  name: 'Indeks Massa',
					  data: [<?php echo $berat; ?>]
					}],
					  chart: {
					  height: 500,
					  type: 'line',
					  zoom: {
						enabled: false
					  },
					  animations: {
						enabled: false
					  }
					},
					markers: {
				    		
					  size: [0,0,0,0,0,0,0,4],
					  hover: {
						size: 10
					  }
					},
					stroke: {
					  width: [1,1,1,1,1,1,1,4],
					  curve: 'straight'
					},
					labels: [<?php echo $umur; ?>],
					title: {
					  text: 'Grafik Penilaian Status Gizi Berdasarkan Indeks Masa Umur 24-60 Bulan'
					},
					yaxis: {
						 tickAmount: 16,
						 //min:45,
						 //max:95,
						axisTicks: {
							show: false
						},
						title: {
							text: 'Indeks Massa Tubuh (IMT)'
						  },
						  
					},
					grid: {
						
					  row: {
						colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5
					  },
					  column:{
						//colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
						opacity: 0.5  
					  },
					  xaxis: {
							lines: {
								show: true
							}
						},   
						yaxis: {
							lines: {
								show: true
							}
						},  
					},
					xaxis: {
						 axisTicks: {
							show: false
					  	},
						title: {
							text: 'Umur (Bulan)'
						  },
						lines: {
						  show: true
						}
					},
					};

					var chart = new ApexCharts(document.querySelector("#container"), options);
					chart.render();
				  
				  
					</script>				 
				  <?php } ?>
				  <?php } ?>
				  
				</div>
			</div>
			
          </div>
        </div>
      </section>
	  