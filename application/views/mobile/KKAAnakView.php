<body>
	<?php $this->load->view('sites/Loader'); ?>
	<main class="main-wrapper">    
	<section class="section-wrap" style="margin-top:-50px">
        <div class="container">
			<?php if ($this->input->get('tab')==''){
				  
				  	// cek apakah pernah ada isian
					$tidb="";
					$tid=$this->ReferensiModel->LoadSQL("SELECT MAX(tugas_id) judul FROM children_kka WHERE children_id='".$rw['id']."'");
					if ($tid<1){
						// umur = umur skrg-1
						$umurcek=$umur-1;
						if ($umur>=39) $umurcek=$umur-3;
						if ($umurcek==2) $umurcek=3;
						
						$sql="SELECT b.* FROM umur_tpa a JOIN tugas_kka b ON a.tpa_id=b.umur  WHERE a.umur='$umurcek'";
						
						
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
						//	$umurblnmin=$this->ReferensiModel->LoadSQL("SELECT MAX(umur_pengisian) judul FROM children_kka WHERE children_id='".$rw['id']."' AND status IS NULL");
							$umurblnmin=$this->ReferensiModel->LoadSQL("SELECT MAX(umur_pengisian) judul FROM children_kka WHERE children_id='".$rw['id']."' AND umur_pengisian<>'$umur' AND status IS NULL");
						
							
							$sql="SELECT tugas_id judul FROM children_kka WHERE children_id='".$rw['id']."' AND umur_pengisian='$umurblnmin' AND status IS NULL AND tugas_id NOT IN( SELECT IFNULL(tugas_id,'') FROM children_kka WHERE children_id='".$rw['id']."' AND umur_pengisian='$umur') ORDER BY tugas_id ASC LIMIT 1";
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
						
					

						//echo $sql;
						
						$cn=$this->db->query($sql);
						$row=$cn->row_array();
						
						
						
						
						// umur terakhir yg sudah bisa
						$umurterakhir=$this->ReferensiModel->LoadSQL("SELECT MAX(umur) judul FROM children_kka WHERE children_id='".$rw['id']."' AND IFNULL(status,'')='1'");
						
					}
					
					
					
				  
				  ?>           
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
								<div id="collapse-1" class="collapse in" data-parent="#accordion" role="tabpanel" aria-labelledby="heading-1">
								  
								  	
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
								  	<form method="post" action="<?php echo base_url(); ?>mobile/insertkka">
										<input type="hidden" name="chid" id="chid" value="<?php echo $rw['id']; ?>">
										<input type="hidden" name="taskid" id="taskid" value="<?php echo $row['umur']; ?>">
										<input type="hidden" name="userid" id="userid" value="<?php echo $rw['user_id']; ?>">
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
											echo '<div class="accordion__body center" style="background-color:red;"><blockquote><p style="color:white">Perkembangan anak Anda tidak sesuai dengan usianya di bulan ini.<br>Lakukan stimulasi pada anak Anda dengan cara:</p>
												<p class="big" style="color:white">'.$pesan.'</p>
												</blockquote></div>';
										}else{
											echo '<div class="accordion__body center" style="background-color:green;"><blockquote><p style="color:white">Selamat ibu <b>'.$this->ReferensiModel->LoadSQL("SELECT name judul FROM users WHERE id IN(SELECT user_id FROM children WHERE id='".$rw['id']."')").'</b>, Perkembangan Anak Anda sudah sesuai dengan umur.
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
								echo '<td>'.$rw->umur.'</td>';
								//echo '<td>'.$rw->jawaban.'</td>';
								echo '<td>'.$rw->tglpengisian.'</td>';
								echo '<td>'.$rw->kesimpulan.'</td>';
								echo '<td>'.$rw->statuspesan.'</td>';
								
								echo '</tr>';
								
							}
						?>
						</table>
						
                    </div>
				  <style>
				  	.big{
						font-size:25px;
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
		</div>
      </section>
	</main>
	<?php $this->load->view('sites/FooterJs'); ?>
	<script>
	/*
	$('#ckstatus').change(function() {
		console.log('ckstatus');
		if(this.checked) {
			console.log('Ya');
			$('#dvumur').show();
			$("#umur").prop('required',true);
			
		}else{
			$('#dvumur').hide();
			$("#umur").prop('required',false);
		}
		        
	});
	*/
	$('input[type=radio][name=ckstatus]').change(function() {
		if (this.value == '1') {
			$('#dvumur').show();
			$("#umur").prop('required',true);
		}
		else if (this.value == '') {
			$('#dvumur').hide();
			$("#umur").prop('required',false);
		}
	});
	</script>
</body>
</html>