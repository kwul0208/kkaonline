<body>
	<?php $this->load->view('sites/Loader'); ?>
	<main class="main-wrapper">    
	<section class="section-wrap" style="margin-top:-50px">
        <div class="container">
			<?php if ($action=='reginfo'){ ?>
			<div class="row card-row">
				<div class="col-lg-4">
					<img src="<?php echo base_url(); ?>assets/images/family.jpeg" class="img-fluid" alt="Responsive image">
            	</div>
				<div class="col-lg-8">              
					<h2 class="promo-section__title promo-section__title--boxed"><?php echo $selamat; ?>,<br>Selamat Bergabung</h2>
					<?php echo $this->session->flashdata('response'); ?>
					<a href="http://local/FirstPage" class="btn btn--lg btn--color btn--icon">
						<span>Masuk</span>
						<i class="ui-arrow-right"></i>
					</a>
				</div>
			</div>			
			<?php } ?>
			<?php if ($action=='reguser'){ ?>
          	<div class="row card-row">
			<div class="col-lg-12">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>mobile/submitRegUser">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
					<h3 class="box-title m-b-20">Selamat Datang</h3>
					<span>Mari bergabung bersama <?php echo APP_SHORT_TITLE; ?>.</span>
					
					<!--<p><a href="http://local/FirstPage">Link to custom screen</a></p>-->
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
							<div class="g-recaptcha" data-sitekey="6Le2H8AbAAAAAK7viSR9bKsPXD4pZrhdpbBmJ1Ft"></div>
					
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
		</div>
			<?php } ?>
		</div>
      </section>
	</main>
	<?php $this->load->view('sites/FooterJs'); ?>
	<script src='https://www.google.com/recaptcha/api.js'></script>
	<script>
		$('.select2').select2({width:'100%',allowClear: true,placeholder: ""});
		$("#isbkb").change(function(){
			if ($(this).val()=='Tidak') {$('#divbkb').hide();} else  {$('#divbkb').show();}
		});
		$("#prop").change(function(){
			var prop = $("#prop").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKabupaten",
				data: "prop="+prop,
				cache: false,
				success: function(data){
					$("#kab").html(data);
					//$('#kab').val(null).trigger('change');
					$("#kec").html('');
					$("#kel").html('');
					
				}
			});
		});
		$("#kab").change(function(){
			var prop = $("#prop").val();
			var kab = $("#kab").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKecamatan",
				data: "prop="+prop+"&kab="+kab,
				cache: false,
				success: function(data){
					$("#kec").html(data);
					$("#kel").html('');
					
				}
			});
		});
		$("#kec").change(function(){
			var prop = $("#prop").val();
			var kab = $("#kab").val();
			var kec = $("#kec").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKelurahan",
				data: "prop="+prop+"&kab="+kab+"&kec="+kec,
				cache: false,
				success: function(data){
					$("#kel").html(data);
					
				}
			});
		});
		$( "#bkb").select2({        
						ajax: {
							url: "<?php echo base_url(); ?>user/getBKB",
							dataType: 'json',
							delay: 250,
							data: function (params) {
								return {
									prop:$('#prop').select2('data')[0].text,
									kab:$('#kab').select2('data')[0].text,
									kec:$('#kec').select2('data')[0].text,
									kel:$('#kel').select2('data')[0].text,
									q: params.term // search term
								};
							},
							processResults: function (data) {
								// parse the results into the format expected by Select2.
								// since we are using custom formatting functions we do not need to
								// alter the remote JSON data
								return {
									results: data
								};
							},
							cache: true
						},
						//minimumInputLength: 2,
						width:"100%",
						allowClear: true,
						placeholder: ""
	});
		$('#regform').validate({
			rules: {
				nik : {
                    minlength : 16
                },
				 pwd : {
                    minlength : 6
                },
                cpwd : {
                    minlength : 6,
                    equalTo : "#pwd"
                },
				hp: {
					required: true,
					minlength : 8,
					number: true,
					remote: {
                        url: "<?php echo base_url(); ?>user/checkHP",
                        type: "post",
                        data: {
                          email: function() {
                            return $( "#hp" ).val();
                          }
                        }
                      } 
				},/*
				email: {
					required: true,
					email: true,
					remote: {
                        url: "<?php echo base_url(); ?>user/checkEmail",
                        type: "post",
                        data: {
                          email: function() {
                            return $( "#email" ).val();
                          }
                        }
                      }     
				}*/

			},
			messages:{/*
				email: {
                    remote: "Email sudah di pakai user lain."
                },*/
				hp: {
                    remote: "No HP sudah di pakai user lain."
                }				
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});
	</script>
</body>
</html>