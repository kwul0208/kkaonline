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
                        <a href="<?php echo base_url();?>user/detilkka?tab=&hid=<?php echo $this->input->get('hid'); ?>" class="tabs__url tabs__trigger">Kartu Kembang Anak</a>
                      </li>
                      <li class="tabs__item <?php if ($this->input->get('tab')=='chart') echo 'tabs__item--active'; ?>">
                        <a href="<?php echo base_url();?>user/detilkka?tab=chart&hid=<?php echo $this->input->get('hid'); ?>" class="tabs__url tabs__trigger">Grafik</a>
                      </li>
					  <li class="tabs__item <?php if ($this->input->get('tab')=='profil') echo 'tabs__item--active'; ?>">
                        <a href="<?php echo base_url();?>user/detilkka?tab=profil&hid=<?php echo $this->input->get('hid'); ?>" class="tabs__url tabs__trigger">Profil</a>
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
								<div class="col-lg-3 group">
									<label>NIK Anak</label>
									<input class="form-control numbers" name="nik" id="nik" value="<?php echo $rw['nik_anak']; ?>"  type="text"> 
								</div>
								<div class="col-lg-2 group">
									<label>Jenis Kelamin</label>
									<?php
										$list=array("Laki-Laki","Perempuan");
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
									<label>Bina Keluarga Balita</label>
									<?php
										$isbkb=$this->ReferensiModel->LoadSQL("SELECT isBkb judul FROM users WHERE id='".$this->session->userdata('id')."'");
										$list=array("Ya","Tidak");
										$this->ReferensiModel->LoadList($list,$list,'isbkb',$isbkb,'class="form-control" disabled','');
									?>	
								</div>
								<div class="col-lg-3 group" <?php if ($isbkb=='Tidak') echo 'display:none'; ?>>
									<label>Nama Kelompok BKB</label>
									<?php
										$bkb=$this->ReferensiModel->LoadSQL("SELECT bkb judul FROM users WHERE id='".$this->session->userdata('id')."'");
										
										$sql="SELECT id kode,NamaKelompok nilai FROM bkb_alamat_detail WHERE id='".$bkb."'";								
										echo $this->ReferensiModel->LoadListMaster($sql,'bkb',$bkb,'class="form-control select2" disabled');
									?>
								</div>
							</div> 
							<div class="row">
								<div class="col-lg-3 group">
									<label>Menggunakan Kartu Menuju Sehat</label>
									<?php
										$list=array("Ya","Tidak");
										$this->ReferensiModel->LoadList($list,$list,'iskms',$rw['isKms'],'class="form-control" required','');
									?>	
								</div>
								<div class="col-lg-3 group">
									<label>Ikut Posyandu ?</label>
									<?php
										$list=array("Ya","Tidak");
										$this->ReferensiModel->LoadList($list,$list,'ikut',$rw['isposyandu'],'class="form-control" required','');
									?>	
								</div>
								<div class="col-lg-4 group" id="div1" style="<?php if ($rw['isposyandu']=='Tidak') echo 'display:none'; ?>">
									<label>Posyandu</label>
									<input class="form-control" name="posyandu" id="posyandu" type="text" value="<?php echo $rw['posyandu']; ?>"> 
								</div>
								<div class="col-lg-2 group" id="div2" style="<?php if ($rw['isposyandu']=='Tidak') echo 'display:none'; ?>">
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
				  	// first run if not exist
					/*
					$num=$this->ReferensiModel->LoadSQL("SELECT COUNT(*) judul FROM children_kka WHERE md5(children_id)='".$this->input->get('hid')."'");
				  	if ($num<1){
						// insert master
						$hid=$this->ReferensiModel->LoadSQL("SELECT id judul FROM children WHERE md5(id)='".$this->input->get('hid')."'");
						$sql="INSERT INTO children_kka (children_id,tugas_id,creationdate)  SELECT '$hid' id,umur,NOW() tgl FROM tugas_kka ORDER BY umur";
						$save=$this->db->query($sql);
					}
					*/
				  
				  	// cek apakah pernah ada isian
					$tidb="";
					$tid=$this->ReferensiModel->LoadSQL("SELECT MAX(tugas_id) judul FROM children_kka WHERE children_id='".$rw['id']."'");
					if ($tid<1){
						// umur = umur skrg-1
						$umurcek=$umur-1;
						if ($umur>=39) $umurcek=$umur-3;
						if ($umurcek==2) $umurcek=3;
						
						$sql="SELECT b.* FROM umur_tpa a JOIN tugas_kka b ON a.tpa_id=b.umur  WHERE a.umur='$umurcek'";
						//echo $sql;
						
						$cn=$this->db->query($sql);
						$row=$cn->row_array();
						
						$umurterakhir=0;
						$status="";
					}else{
						
						
						
						
						// cek apakah isian terakhir sdh bisa
						$sql="SELECT MAX(tugas_id) judul FROM children_kka WHERE children_id='".$rw['id']."' ORDER BY creationdate DESC LIMIT 1";
						//echo $sql;
						$tid=$this->ReferensiModel->LoadSQL($sql);
						
						if ($tid==''){
							
							// cek min id terakhir yg belum bisa 
							$sql="SELECT MIN(tugas_id) judul FROM children_kka WHERE children_id='".$rw['id']."' AND status IS NULL";
							$status=$this->ReferensiModel->LoadSQL($sql);
							if ($status>0){
								$sql="SELECT * FROM tugas_kka WHERE umur>='$status' ORDER BY umur ASC LIMIT 1";
								
								// cek max id pengisian belum bisa sesuai umur sekarang
								$status=$this->ReferensiModel->LoadSQL("SELECT MAX(tugas_id) judul FROM children_kka WHERE children_id='".$rw['id']."' AND status IS NULL AND umur='$umur'");
								if ($status>0){
									$sql="SELECT * FROM tugas_kka WHERE umur>'$status' ORDER BY umur ASC LIMIT 1";
								}else{									
									
									// jika isian di umur berjalan sudah ada
									$numcek=$this->ReferensiModel->LoadSQL("SELECT MIN(tugas_id) judul FROM children_kka WHERE children_id='".$rw['id']."' AND umur='$umur'");
									if ($numcek>0){
										// baca isian terakhir umur sekarang dari id terakhir isian
										$maxid=$this->ReferensiModel->LoadSQL("SELECT tugas_id judul FROM children_kka WHERE children_id='".$rw['id']."' ORDER BY creationdate DESC LIMIT 1");
										$sql="SELECT * FROM tugas_kka WHERE umur>'$maxid' ORDER BY umur ASC LIMIT 1";
									}
								}

								

							}else{
								$sql="SELECT * FROM tugas_kka WHERE umur>'$tid' ORDER BY umur ASC LIMIT 1";
								$status="";
							}
						
						} else {
							// cek apakah ada pengisian yg belum bisa dari bulan kemarin
							//$umurblnmin=$umur-1;
							$umurblnmin=$this->ReferensiModel->LoadSQL("SELECT MAX(umur_pengisian) judul FROM children_kka WHERE children_id='".$rw['id']."' AND umur_pengisian<>'$umur' AND status IS NULL");
							//echo "SELECT MAX(umur_pengisian) judul FROM children_kka WHERE children_id='".$rw['id']."' AND status IS NULL";
							
							$sql="SELECT tugas_id judul FROM children_kka WHERE children_id='".$rw['id']."' AND umur_pengisian='$umurblnmin' AND status IS NULL AND tugas_id NOT IN( SELECT IFNULL(tugas_id,'') FROM children_kka WHERE children_id='".$rw['id']."' AND umur_pengisian='$umur') ORDER BY tugas_id ASC LIMIT 1";
							//echo $sql;
							
							$tidb=$this->ReferensiModel->LoadSQL($sql);
							
							if ($tidb>0){
								$status="";
								$sql="SELECT * FROM tugas_kka WHERE umur='$tidb' ORDER BY umur ASC LIMIT 1";
								//echo $sql;
							}else{
								// baca tugas sesuai dengan umur
								//$sql="SELECT * FROM tugas_kka WHERE umur='$umur' ORDER BY umur ASC LIMIT 1";
								$sql="SELECT * FROM tugas_kka WHERE umur>'$tid' ORDER BY umur ASC LIMIT 1";
								// tambah validasi khusus utk 36 tahun ke atas yg sesuai dengan umur saja
								if ($umur>36){
									$sql="SELECT * FROM tugas_kka WHERE umur>'$tid'  AND umur <='$umur' ORDER BY umur ASC LIMIT 1";
								}
								$status="";
							}
														
							/*
							$sql="SELECT * FROM tugas_kka WHERE umur>'$tid' ORDER BY umur ASC LIMIT 1";
							$status="";
							*/
						}
						
						
						
						/*
						// cek status terakhir yg belum bisa
						$status=$this->ReferensiModel->LoadSQL("SELECT MIN(tugas_id) judul FROM children_kka WHERE children_id='".$rw['id']."' AND status IS NULL");
						if ($status>0) 	{
							$sql="SELECT * FROM tugas_kka WHERE umur='$status' ORDER BY umur ASC LIMIT 1";
							// cek jika yg belum bisa sdh ada di umur=umur berjalan, baca di atas nya
							$numbelum=$this->ReferensiModel->LoadSQL("SELECT COUNT(*) judul FROM children_kka WHERE children_id='".$rw['id']."' AND umur='$umur' AND status IS NULL");
							if ($numbelum>0){
								$sql="SELECT * FROM tugas_kka WHERE umur>'$tid' ORDER BY umur ASC LIMIT 1";
							}
							
							// cek apakah yg belum bisa sdh bisa

							
							$numcek=$this->ReferensiModel->LoadSQL("SELECT MIN(tugas_id) judul FROM children_kka WHERE children_id='".$rw['id']."' AND tugas_id='$status' AND status IS NOT NULL");
							if ($numcek>0){
							    $sql="SELECT * FROM tugas_kka WHERE umur>'$numcek' ORDER BY umur ASC LIMIT 1";
							}
							
							
						}else{
							$sql="SELECT * FROM tugas_kka WHERE umur>'$tid' ORDER BY umur ASC LIMIT 1";
							//echo 'sql disini';
						}
						*/

						//echo $sql;
						
						$cn=$this->db->query($sql);
						$row=$cn->row_array();
						
						
						
						
						// umur terakhir yg sudah bisa
						$umurterakhir=$this->ReferensiModel->LoadSQL("SELECT MAX(umur) judul FROM children_kka WHERE children_id='".$rw['id']."' AND IFNULL(status,'')='1'");
						
					}
					
					
				  
				  ?>
                  <div class="tabs__content tabs__content-trigger">             
                    <div class="tabs__content-pane tabs__content-pane--active" id="tab-1">
						
						<div id="accordion">
							<div class="accordion">
							  <div class="accordion__panel">
								<div class="accordion__heading" id="heading-1">
								  <a data-toggle="collapse" href="#collapse-1" class="accordion__link accordion--is-open" aria-expanded="true" aria-controls="collapse-1">
									<h4><?php if ($row['kode']!='') { echo $this->ReferensiModel->LoadSQL("SELECT deskripsi judul FROM kka_deskripsi WHERE kode='".$row['kode']."'").' ('.$row['kode'].') (Usia '.$row['umur'].' Bulan)';} else echo 'Kesimpulan'; ?></h4>
									<span class="accordion__toggle"></span>
								  </a>
								</div>
								<div id="collapse-1" class="collapse show in" data-parent="#accordion" role="tabpanel" aria-labelledby="heading-1">
								  
								  	
									<?php 
									// jika pengisian terakhir < umur
									if ($tid<$umur){ 
										// cek apakah ada status null 3 bulan berturut2
										$numrujuk=0;
										if ($status>0){
											// cek umur terakhir
											$umurbelum=$this->ReferensiModel->LoadSQL("SELECT MAX(umur) judul FROM children_kka WHERE children_id='".$rw['id']."' AND status IS NULL");
											
											if ($umurbelum>0){
												$umur1=$umurbelum;
												$umur2=$umurbelum-1;
												$umur3=$umurbelum-2;
												$sql="SELECT COUNT(*) judul FROM children_kka WHERE children_id='".$rw['id']."' AND status IS NULL AND umur IN('".$umur1."','".$umur2."','".$umur3."')";
												$numrujuk=$this->ReferensiModel->LoadSQL($sql);
											}
										}
									
									?>
									<?php if ($numrujuk==3 && $umur <= $umurbelum){ 
										// update status rujuk
										$sql="UPDATE children SET is_rujuk='1',updated_at=NOW() WHERE id='".$rw['id']."' AND is_rujuk IS NULL";
										$save=$this->db->query($sql);
									?>
									<div class="accordion__body center" style="background-color:red;">
										<blockquote><p style="color:white">Perkembangan anak Anda tidak sesuai dengan usianya 3 bulan berturut-turut.</p>
											<p class="big" style="color:white">Mohon di rujuk ke dokter anak terdekat.<br>Terimakasih.</p>
										</blockquote>
									</div>
									<?php } else {
										if (!empty($row)){	
									?>
									<div class="accordion__body center">
								  	<form method="post" action="<?php echo base_url(); ?>user/insertkka">
										<input type="hidden" name="chid" id="chid" value="<?php echo $rw['id']; ?>">
										<input type="hidden" name="taskid" id="taskid" value="<?php echo $row['umur']; ?>">
										<input type="hidden" name="umurjalan" id="umurjalan" value="<?php echo $umur; ?>">										
										<blockquote><p>Apakah anak anda  sudah bisa melakukan aktifitas dibawah ?</p><p class="big"><?php echo $row['tugas']; ?></p></blockquote><br> 
										
										<div class="switchs">	
											<input type="radio" name="ckstatus" id="yes" value="" checked>
											<label for="yes">Tidak</label>
											<input type="radio" name="ckstatus" id="no" value="1">
											<label for="no">Ya</label>
											<span class="switchFilter"></span>
										 </div>
										<!--Belum <label class="switch"><input type="checkbox" id="ckstatus" name="ckstatus" value="1"/><span class="slider"></span></label> Sudah-->
										<div align="center">
											<div id="dvumur" style="display:none">
											<p><br>Pada umur berapa ?</p>
											<?php

												// ditambahkan validasi umur diluar yg pernah mengisi Tidak
												//$sql="SELECT DISTINCT umur kode, CONCAT(umur,' Bulan') nilai FROM tugas_kka WHERE umur <= '$umur' AND umur >='".$umurterakhir."' AND umur > IFNULL((SELECT MIN(umur) FROM children_kka WHERE children_id='".$rw['id']."' AND status  IS NULL),0) ORDER BY umur";
												if ($tidb>0) $sql="SELECT DISTINCT umur kode, CONCAT(umur,' Bulan') nilai FROM tugas_kka WHERE umur <= '$umur' AND umur >='".$umurterakhir."' AND umur > IFNULL((SELECT MIN(umur) FROM children_kka WHERE children_id='".$rw['id']."' AND status  IS NULL),0) ORDER BY umur";
													else
													$sql="SELECT DISTINCT umur kode, CONCAT(umur,' Bulan') nilai FROM tugas_kka WHERE umur <= '$umur' AND umur >='".$umurterakhir."' ORDER BY umur";
													
														
												echo $this->ReferensiModel->LoadListMaster($sql,'umur','','class="form-control" style="width:20%"');
											?>
											</div>
											<br>
											<button id="btnsimpan" class="btn btn--lg btn--alt-color btn--icon">
												<span>Simpan</span>
												<i class="ui-arrow-right"></i>
											</button>
										</div>
									</form>	
									 </div>
										<?php } else{
											// jika kosong info kan
												echo '<div class="accordion__body center" style="background-color:red;">
													<blockquote><p style="color:white">Belum ada tugas yang sesuai untuk usia bulan sekarang.</p>
													</blockquote></div>';
											
											
										} ?>
									<?php } ?>
									<?php } else{
										// cek status pengisian terakhir
										$statusisi=$this->ReferensiModel->LoadSQL("SELECT status judul FROM children_kka WHERE children_id='".$rw['id']."' AND tugas_id='$umur'");										
										// jika belum bisa
										if ($statusisi==''){
											$pesan=$this->ReferensiModel->LoadSQL("SELECT CASE WHEN IFNULL(status,'')<>'1' THEN pesan END judul
												FROM children_kka a JOIN tugas_kka b ON a.tugas_id=b.umur  
												JOIN children c ON a.children_id=c.id
												WHERE children_id='".$rw['id']."' AND tugas_id='$umur' ORDER BY tugas_id DESC");
											echo '<div class="accordion__body center" style="background-color:red;"><blockquote><p style="color:white">Perkembangan anak Anda tidak sesuai dengan usianya di bulan ini. Lakukan stimulasi pada anak Anda dengan cara:</p>
												<p class="big" style="color:white">'.$pesan.'</p>
												</blockquote></div>';
										}else{
											echo '<div class="accordion__body center" style="background-color:green;"><blockquote><p style="color:white">Selamat ibu <b>'.$this->session->userdata('fullName').'</b>, Perkembangan Anak Anda sudah sesuai dengan umur.
													<br>Jangan lupa untuk memantau perkembangan Anak setiap bulannya.<br>Terimakasih.</p>
												</blockquote></div>';
										}
									}
									?>
								 
								</div>
							  </div>
							</div>
						</div>
						<b>Riwayat Perkembangan Anak</b>
						<table class="table table-responsive table-bordered table-striped ">
						<tr><th>Aspek Perkembangan</th><th>Bulan Perkembangan</th><th>Tugas Perkembangan</th><th>Anak mampu/bisa melakukan tugas perkembangan pada umur (bulan)</th><th>Umur (Bulan)</th><th>Tanggal Pengisian</th><th>Kesimpulan</th><th>Rekomendasi stimulasi yg harus dilakukan orang tua</th></tr>
						<?php
							$sql="SELECT a.*,CASE WHEN a.status='1' THEN 'Ya' ELSE 'Tidak' END jawaban, CASE WHEN IFNULL(status,'')<>'1' THEN pesan END statuspesan,tugas,b.kode,
								CASE WHEN IFNULL(status,'')='1' THEN DATE_FORMAT(DATE_ADD(birthdate, INTERVAL a.umur MONTH),'%b-%y') ELSE '' END bulan,
								CASE WHEN IFNULL(status,'')='1' THEN a.umur ELSE '' END umurfinal,b.umur kkaid,
								DATE_FORMAT(a.creationdate,'%d-%m-%Y') tglpengisian,d.deskripsi								
							FROM children_kka a JOIN tugas_kka b ON a.tugas_id=b.umur  
							JOIN children c ON a.children_id=c.id
							LEFT JOIN kka_deskripsi d ON b.kode=d.kode
							WHERE children_id='".$rw['id']."' ORDER BY a.creationdate DESC";
							//echo $sql;
							$cn = $this->db->query($sql);
							foreach ($cn->result() as $rw){
								echo '<tr>';
								echo '<td>'.$rw->deskripsi.' ('.$rw->kode.')</td>';
								echo '<td>'.$rw->kkaid.'</td>';
								echo '<td>'.$rw->tugas.'</td>';
								echo '<td>'.$rw->umurfinal.'</td>';
								echo '<td>'.$rw->umur_pengisian.'</td>';
								//echo '<td>'.$rw->jawaban.'</td>';
								echo '<td>'.$rw->tglpengisian.'</td>';
								echo '<td>'.$rw->kesimpulan.'</td>';
								echo '<td>'.$rw->statuspesan.'</td>';
								
								echo '</tr>';
								
							}
						?>
						</table>
						
                    </div>
                    
                  </div> 
				  <style>
				  	.big{
						font-size:40px;
					}
					.switchFilter {
					  width: 0;
					  display: inline-block;
					  background-color: #DB6576;
					  position: absolute;
					  left: 0;
					  opacity: 0;
					  top: 0;
					  bottom: 0;
					  z-index: -1;
					  -webkit-transition: all 0.4s cubic-bezier(0, 0, 0.25, 1);
					  -moz-transition: all 0.4s cubic-bezier(0, 0, 0.25, 1);
					  transition: all 0.4s cubic-bezier(0, 0, 0.25, 1);
					}

					label {
					  cursor: pointer;
					  text-transform: uppercase;
					  border: 1px solid #3D4349;
					  width: 85px;
					  padding: 15px 0;
					  text-align: center;
					  display: inline-block;
					  -webkit-transition: all 0.4s;
					  -moz-transition: all 0.4s;
					  transition: all 0.4s;
					  margin-right: 10px;
					}

					.switchs {
					  position: relative;
					  display: inline-block;
					  left: 50%;
					  right: auto;
					  -webkit-transform: translateX(-50%);
					  -moz-transform: translateX(-50%);
					  -ms-transform: translateX(-50%);
					  -o-transform: translateX(-50%);
					  transform: translateX(-50%);
					  z-index: 1;
					  /*margin: 2em 0;*/
					}
					.switchs input[type="radio"] {
					  visibility: hidden;
					  position: absolute;
					  height: 100%;
					}
					.switchs input[type="radio"]#yes:checked ~ label[for="yes"] {
					  color: white;
					  border: 1px solid #DB6576;
					}
					.switchs input[type="radio"]#yes:checked ~ .switchFilter {
					  left: 0;
					  opacity: 1;
					  width: 87px;
					}
					.switchs input[type="radio"]#no:checked ~ label[for="no"] {
					  color: white;
					  border: 1px solid #008000;
					  background-color:#008000;
					}
					.switchs input[type="radio"]#no:checked ~ .switchFilter {
					  left: 98px;
					  width: 85px;
					  opacity: 1;
					}
				  </style>
				  <?php } ?>
				  <?php if ($this->input->get('tab')=='chart'){?>
				  <div class="tabs__content tabs__content-trigger">             
                    <div class="tabs__content-pane tabs__content-pane--active" id="tab-1">
						<a href="<?php echo base_url(); ?>user/detilkka?hid=<?php echo $this->input->get('hid'); ?>&tab=chart" class="pricing__button btn btn--lg btn--color"><span>Usia 0-36 bulan</span></a> <a href="<?php echo base_url(); ?>user/detilkka?hid=<?php echo $this->input->get('hid'); ?>&tab=chart&type=chart2" class="pricing__button btn btn--lg btn--alt-color"><span>Usia 36-72 bulan</span></a>
						<div id="container" class="table-responsive">
						</div>					
					</div>
				  </div>
				  <style>
					#container {
					  width: 100%;
					  height: 600px;
					  margin: 0;
					  padding: 0;
    				}
					
				  </style>
				  <?php
				  	$ltinggi[]='0';
					$ltinggi[]='11';
					$ltinggi[]='22';
					$ltinggi[]='35';
					$ltinggi[]='46';
					$ltinggi[]='59';
					$ltinggi[]='71';
					$ltinggi[]='83';
					$ltinggi[]='95';
					$ltinggi[]='107';
					$ltinggi[]='119';
					$ltinggi[]='132';
					$ltinggi[]='144';
					$ltinggi[]='156';
					$ltinggi[]='167';
					$ltinggi[]='179';
					$ltinggi[]='191';
					$ltinggi[]='203';
					$ltinggi[]='215';
					$ltinggi[]='227';
					$ltinggi[]='239';
					$ltinggi[]='251';
					$ltinggi[]='263';
					$ltinggi[]='275';
					$ltinggi[]='287';
					$ltinggi[]='299';
					$ltinggi[]='311';
					$ltinggi[]='323';
					$ltinggi[]='335';
					$ltinggi[]='347';
					$ltinggi[]='359';
					$ltinggi[]='371';
					$ltinggi[]='383';
					$ltinggi[]='395';
					$ltinggi[]='407';
					$ltinggi[]='419';


					$ltinggi[39]='0';
					$ltinggi[42]='43';
					$ltinggi[45]='86';
					$ltinggi[48]='127';
					$ltinggi[51]='168';
					$ltinggi[54]='209';
					$ltinggi[57]='250';
					$ltinggi[60]='291';
					$ltinggi[63]='333';
					$ltinggi[66]='374';








					$alist=array(39,42,45,48,51,54,57,60,63,66);
					$y[1]=698;
					$y[2]=687;
					$y[3]=676;
					$y[4]=663;
					$y[5]=652;
					$y[6]=639;
					$y[7]=627;
					$y[8]=615;
					$y[9]=603;
					$y[10]=591;
					$y[11]=579;
					$y[12]=566;
					$y[13]=554;
					$y[14]=542;
					$y[15]=531;
					$y[16]=519;
					$y[17]=507;
					$y[18]=495;
					$y[19]=483;
					$y[20]=471;
					$y[21]=459;
					$y[22]=447;
					$y[23]=435;
					$y[24]=423;
					$y[25]=411;
					$y[26]=399;
					$y[27]=387;
					$y[28]=375;
					$y[29]=363;
					$y[30]=351;
					$y[31]=339;
					$y[32]=327;
					$y[33]=315;
					$y[34]=303;
					$y[35]=291;
					$y[36]=279;

					$x[1]=384;
					$x[2]=396;
					$x[3]=410;
					$x[4]=423;
					$x[5]=436;
					$x[6]=448;
					$x[7]=460;
					$x[8]=474;
					$x[9]=488;
					$x[10]=500;
					$x[11]=513;
					$x[12]=525;
					$x[13]=539;
					$x[14]=552;
					$x[15]=565;
					$x[16]=578;
					$x[17]=591;
					$x[18]=602;
					$x[19]=614;
					$x[20]=626;
					$x[21]=640;
					$x[22]=654;
					$x[23]=667;
					$x[24]=680;
					$x[25]=693;
					$x[26]=704;
					$x[27]=717;
					$x[28]=730;
					$x[29]=743;
					$x[30]=756;
					$x[31]=769;
					$x[32]=782;
					$x[33]=795;
					$x[34]=808;
					$x[35]=821;
					$x[36]=834;
					







				  	if ($this->input->get('type')==''){
						//$sql="SELECT a.umur kkaid,b.tugas_id FROM tugas_kka a JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' ) b ON a.umur=b.umur ORDER BY a.umur";
						$sql="SELECT DISTINCT tugas_id FROM children_kka WHERE children_id='".$rw['id']."' AND status='1' AND tugas_id<'39' ORDER BY tugas_id";
						//echo $sql;
						$cn = $this->db->query($sql);
						foreach ($cn->result() as $row){
							//echo $row->tugas_id.'<br>';
							if ($row->tugas_id!='' && $row->tugas_id<37) echo '<img src="'.base_url().'assets/images/red-cross.png" style="height:12px;position:absolute; left: 362px;top: '.(698-($ltinggi[$row->tugas_id-1])).'px;">';
						}
						
						// tandain utk yg tidak bisa
						$sql="SELECT umur,tugas_id FROM children_kka WHERE children_id = '".$rw['id']."' AND status IS NULL";
						$cn = $this->db->query($sql);
						foreach ($cn->result() as $row){
							if (!empty($x[$row->umur])) echo '<img src="'.base_url().'assets/images/blue-cross.png" style="height:12px;position:absolute; left: '.$x[$row->umur].'px;top: '.$y[$row->tugas_id].'px;">';
						}
						
						/*
						for ($i=1;$i<=36;$i++) {
							echo '<img src="'.base_url().'assets/images/blue-cross.png" style="height:12px;position:absolute; left: '.$x[$i].'px;top: '.$y[$i].'px;">';
						}
						*/
					}
					if ($this->input->get('type')=='chart2'){
						//$sql="SELECT a.umur kkaid,b.tugas_id FROM tugas_kka a JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' ) b ON a.umur=b.umur ORDER BY a.umur";
						$sql="SELECT DISTINCT tugas_id FROM children_kka WHERE children_id='".$rw['id']."' AND status='1' AND tugas_id > '36' ORDER BY tugas_id";
						//echo $sql;
						$cn = $this->db->query($sql);
						foreach ($cn->result() as $row){
							if ($row->tugas_id!='') echo '<img src="'.base_url().'assets/images/red-cross.png" style="height:12px;position:absolute; left: 552px;top: '.(700-$ltinggi[$row->tugas_id]).'px;">';
						}
						/*
						for ($i=0;$i<count($alist);$i++) {
							echo '<img src="'.base_url().'assets/images/red-cross.png" style="height:12px;position:absolute; left: 552px;top: '.(700-$ltinggi[$alist[$i]]).'px;">';
							//echo $ltinggi[$alist[$i]].'<br>';
						}
						*/
					}
				  ?>
				  <?php } ?>
				  
				</div>
			</div>
			
          </div>
        </div>
      </section>
	  