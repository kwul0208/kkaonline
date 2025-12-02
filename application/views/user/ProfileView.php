    <section class="section-wrap" style="padding-top:150px">
        <div class="container">
		<?php echo $this->session->flashdata('response'); ?>
          <div class="row card-row">
			<div class="col-lg-12">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>user/updateUser">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
					<h3 class="box-title m-b-20">Profil Pengguna</h3>
					<div class="mt-8"><hr><div class="mt-8">
					<div class="row">
						<div class="col-lg-3 group">
							<label>Nama Lengkap</label>
							<input class="form-control" name="nama" id="nama" value="<?php echo $rw['name']; ?>" type="text" required=""> 
						</div>
						<div class="col-lg-3 group">
							<label>NIK</label>
							<input class="form-control" name="nik" id="nik" value="<?php echo $rw['nik']; ?>" type="text" required=""> 
						</div>
						<div class="col-lg-3 group">
							<label>Nomor HP</label>
							<input class="form-control" name="hp" id="hp" type="text" value="<?php echo $rw['nohp']; ?>" disabled> 
						</div>
						<div class="col-lg-3 group">
							<label>Email</label>
							<input class="form-control" name="email" id="email" value="<?php echo $rw['email']; ?>" type="text" disabled> 
						</div>
                    </div> 
					
					<div class="row">
						<div class="col-lg-4 group">
							<label>Propinsi</label>
							<?php
								$sql="SELECT id kode,name nilai FROM province";
								echo $this->ReferensiModel->LoadListMaster($sql,'prop',$rw['province_id'],'class="form-control select2" required');
							?>
													
						</div>
						<div class="col-lg-4 group">
							<label>Kabupaten/Kota</label>
							<?php
								$sql="SELECT id kode,name nilai FROM city WHERE id='".$rw['city_id']."'";
								echo $this->ReferensiModel->LoadListMaster($sql,'kab',$rw['city_id'],'class="form-control select2" required');
							?>
						</div>
						<div class="col-lg-4 group">
							<label>Kecamatan</label>
							<?php
								$sql="SELECT id kode,name nilai FROM district WHERE id='".$rw['kecamatan_id']."'";
								echo $this->ReferensiModel->LoadListMaster($sql,'kec',$rw['kecamatan_id'],'class="form-control select2" required');
							?>
						</div>
						<div class="col-lg-4 group">
							<label>Kelurahan</label>
							<?php
								$sql="SELECT id kode,name nilai FROM subdistrict WHERE id='".$rw['kelurahan_id']."'";
								echo $this->ReferensiModel->LoadListMaster($sql,'kel',$rw['kelurahan_id'],'class="form-control select2" required');
							?>
						</div>
						<div class="col-lg-4 group">
							<label>Bina Keluarga Balita</label>
							<?php
								$list=array(1,0);
								$list2=array('Ya','Tidak');
								
								echo $this->ReferensiModel->LoadList($list2,$list2,'isbkb',$rw['isBkb'],'class="form-control" required','');
							?>
							
						</div>
						<div class="col-lg-4 group" id="divbkb" style="<?php if ($rw['isBkb']=='Tidak') echo 'display:none'; ?>">
							<label>Nama Kelompok BKB</label>
							<?php
								$sql="SELECT id kode,NamaKelompok nilai FROM bkb_alamat_detail WHERE id='".$rw['bkb']."'";
								echo $this->ReferensiModel->LoadListMaster($sql,'bkb',$rw['bkb'],'class="form-control select2"');
							?>
						</div>
						
						
                    </div>
					
					<div class="row">&nbsp;</div>					
                        
					<button class="btn btn--lg btn--color btn--icon">
						<span>Simpan Perubahan</span>
						<i class="ui-arrow-right"></i>
					</button>
					
				</form>  
				</div>
			</div>
			
          </div>
        </div>
      </section>