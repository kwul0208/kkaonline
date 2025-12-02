<body>
	<?php $this->load->view('sites/Loader'); ?>
	<main class="main-wrapper">    
	<section class="section-wrap" style="margin-top:-50px">
        <div class="container">
			<?php if ($action=='profilinfo'){ ?>
			<div class="row card-row">
				<div class="col-lg-4">
					<img src="<?php echo base_url(); ?>assets/images/family.jpeg" class="img-fluid" alt="Responsive image">
            	</div>
				<div class="col-lg-8">              
					<h2 class="promo-section__title promo-section__title--boxed">
					<?php echo $this->session->flashdata('response'); ?>
					<!--
					<a href="http://local/HomeMenu" class="btn btn--lg btn--color btn--icon">
						<span>Home</span>
						<i class="ui-arrow-right"></i>
					</a>
					-->
				</div>
			</div>			
			<?php } ?>
			<?php if ($action=='profiluser' && $tokenval==TOKEN_KKAONLINE){ ?>
          	<div class="row card-row">
			<div class="col-lg-12">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>mobile/updateUser">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
					<input type="hidden" name="userid" value="<?php echo $this->input->get('userid'); ?>"/>
					<h3 class="box-title m-b-20">Profil Pengguna</h3>
					<div class="mt-8"><hr><div class="mt-8">
					<div class="row">
						<div class="col-lg-4 group">
							<label>Nama Lengkap</label>
							<input class="form-control" name="nama" id="nama" value="<?php echo $rw['name']; ?>" type="text" required=""> 
						</div>
						<div class="col-lg-4 group">
							<label>NIK</label>
							<input class="form-control" name="nik" id="nik" value="<?php echo $rw['nik']; ?>" type="text" required=""> 
						</div>
						<div class="col-lg-4 group">
							<label>Nomor HP</label>
							<input class="form-control" name="hp" id="hp" type="text" value="<?php echo $rw['nohp']; ?>" disabled> 
						</div>
						<div class="col-lg-4 group">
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
		</div>
			<?php } ?>
		</div>
      </section>
	</main>
	<?php $this->load->view('sites/FooterJs'); ?>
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

			},
			messages:{			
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