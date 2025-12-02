    <section class="section-wrap" style="padding-top:150px">
        <div class="container">
		<?php echo $this->session->flashdata('response'); ?>
          <div class="row card-row">
			<div class="col-lg-12">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>user/regUser">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
					<h3 class="box-title m-b-20">Selamat Datang</h3>
					<span>Mari bergabung bersama <?php echo APP_SHORT_TITLE; ?>.</span>
					<div class="mt-8"><hr><div class="mt-8">
					<div class="row">
						<div class="col-lg-4 group">
							<label>Nama Lengkap</label>
							<input class="form-control" name="nama" id="nama" type="text" required=""> 
						</div>
						<div class="col-lg-4 group">
							<label>Password</label>
							<input class="form-control" name="pwd" id="pwd" type="password" required=""> 
						</div>
						<div class="col-lg-4 group">
							<label>Confirm Password</label>
							<input class="form-control" name="cpwd" id="cpwd" type="password" required=""> 
						</div>
                    </div> 
					<div class="row">
						<div class="col-lg-4 group">
							<label>NIK</label>
							<input class="form-control" name="nik" id="nik" type="text" required=""> 
						</div>
						<div class="col-lg-4 group">
							<label>Nomor HP</label>
							<input class="form-control" name="hp" id="hp" type="text" required=""> 
						</div>
						<div class="col-lg-4 group">
							<label>Email</label>
							<input class="form-control" name="email" id="email" type="text"> 
						</div>
                    </div>
					<div class="row">
						<div class="col-lg-4 group">
							<label>Propinsi</label>
							<?php
								$sql="SELECT id kode,name nilai FROM province";
								echo $this->ReferensiModel->LoadListMaster($sql,'prop','','class="form-control select2" required');
							?>
													
						</div>
						<div class="col-lg-4 group">
							<label>Kabupaten/Kota</label>
							<select name="kab" id="kab" class="form-control select2" required></select> 
						</div>
						<div class="col-lg-4 group">
							<label>Kecamatan</label>
							<select name="kec" id="kec" class="form-control select2" required></select> 
						</div>
						<div class="col-lg-4 group">
							<label>Kelurahan</label>
							<select name="kel" id="kel" class="form-control select2" required></select>
						</div>
						<div class="col-lg-4 group">
							<label>Bina Keluarga Balita</label>
							<select name="isbkb" id="isbkb" class="form-control" required>
								<option value=""></option>
								<option value="Ya">Ya</option>
								<option value="Tidak">Tidak</option>							
							</select> 
						</div>
						<div class="col-lg-4 group" id="divbkb" style="display:none">
							<label>Nama Kelompok BKB</label>							
							<select name="bkb" id="bkb" class="form-control select2"></select> 
						</div>
						
                    </div>
                    <!--
					<div class="row">
						<div class="col-lg-4 group">
							<label>Captcha</label>
							<input class="form-control" name="captcha" type="text" required=""> 
						</div>
						
						<div class="col-lg-12">
							<label class="form-label">Tulis karakter yang terdapat pada gambar di bawah</label><br>
							<img id="captcha" src="<?php echo base_url();?>index.php/login/securimage" alt="CAPTCHA Image" />
							<br>
							<a href="#" onclick="document.getElementById('captcha').src =  '<?php echo base_url();?>index.php/login/securimage?' + Math.random(); return false;"> [ Ganti gambar ]</a>
						
						</div>
						
                    </div> 
                    -->
                    <div class="row">
					
						<div class="col-lg-12">
							<div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITEKEY; ?>"></div>
					
						</div>
						
                    </div> 
					<div class="row">&nbsp;</div>					
                        
					<button class="btn btn--lg btn--color btn--icon">
						<span>Daftar</span>
						<i class="ui-arrow-right"></i>
					</button>
					
				</form>  
				</div>
			</div>
			
          </div>
        </div>
      </section>
      <script src='https://www.google.com/recaptcha/api.js'></script>