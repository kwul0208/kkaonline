<body>
	<?php $this->load->view('sites/Loader'); ?>
	<main class="main-wrapper">    
	<section class="section-wrap" style="margin-top:-50px">
        <div class="container">
			<?php if ($action=='tambahanakinfo'){ ?>
			<div class="row card-row">
				<div class="col-lg-4">
					<img src="<?php echo base_url(); ?>assets/images/family.jpeg" class="img-fluid" alt="Responsive image">
            	</div>
				<div class="col-lg-8">              
					<h2 class="promo-section__title promo-section__title--boxed">
					<?php echo $this->session->flashdata('response'); ?>
					<a href="#HomeMenu" class="btn btn--lg btn--color btn--icon">
						<span>Daftar Anak</span>
						<i class="ui-arrow-right"></i>
					</a>
				</div>
			</div>			
			<?php } ?>
			<?php if ($action=='tambahanak' && $tokenval==TOKEN_KKAONLINE){ ?>
          	<div class="row card-row">
			<div class="col-lg-12">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>mobile/stambahanak">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
					<input type="hidden" name="kat" value="<?php echo $this->input->get('kat'); ?>"/>
					<input type="hidden" name="userid" value="<?php echo $this->input->get('userid'); ?>"/>
					<h3 class="box-title m-b-20">Tambah Data Anak</h3>
					<div class="mt-8"><hr>
					<div class="mt-8">
					    <!--
					    <a href="#HomeMenu" class="btn btn--lg btn--color btn--icon">
    						<span>Daftar Anak</span>
    						<i class="ui-arrow-right"></i>
					    </a>
					    -->
					<div class="row">
						<div class="col-lg-3 group">
							<label>Nama Lengkap</label>
							<input class="form-control" name="nama" id="nama" type="text" required=""> 
						</div>
						<div class="col-lg-3 group">
							<label>NIK Anak</label>
							<input class="form-control numbers" name="nik" id="nik" type="text"> 
						</div>
						<div class="col-lg-3 group">
							<label>Tanggal Lahir</label>
							<input class="form-control datepicker" name="tgl" id="tgl" type="text" required=""> 
						</div>
						<div class="col-lg-2 group">
							<label>Jenis Kelamin</label>
							<?php
								$list=array("Laki-Laki","Perempuan");
								$this->ReferensiModel->LoadList($list,$list,'jkel','','class="form-control" required','');
							?>							
						</div>
						<div class="col-lg-3 group">
							<label>Berat Badan Lahir (Kg)</label>
							<input class="form-control numbers" name="berat" id="berat" type="text" required=""> 
						</div>
						<div class="col-lg-3 group">
							<label>Panjang Badan Lahir (Cm)</label>
							<input class="form-control numbers" name="tinggi" id="tinggi" type="text" required=""> 
						</div>
						<div class="col-lg-3 group">
									<label>Bina Keluarga Balita</label>
									<?php
										$isbkb=$this->ReferensiModel->LoadSQL("SELECT isBkb judul FROM users WHERE id='".$this->input->get('userid')."'");
										
										$list=array("Ya","Tidak");
										$this->ReferensiModel->LoadList($list,$list,'isbkb',$isbkb,'class="form-control" disabled','');
									?>	
								</div>
								<div class="col-lg-3 group" <?php if ($isbkb=='Tidak') echo 'display:none'; ?>>
									<label>Nama Kelompok BKB</label>
									<?php
										$bkb=$this->ReferensiModel->LoadSQL("SELECT bkb judul FROM users WHERE id='".$this->input->get('userid')."'");
										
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
										$this->ReferensiModel->LoadList($list,$list,'iskms','','class="form-control" required','');
									?>	
								</div>
						<div class="col-lg-3 group">
							<label>Ikut Posyandu ?</label>
							<?php
								$list=array("Ya","Tidak");
								$this->ReferensiModel->LoadList($list,$list,'ikut','','class="form-control" required','');
							?>	
						</div>
						<div class="col-lg-4 group" id="div1" style="display:none">
							<label>Nama Kelompok Posyandu</label>
							<input class="form-control" name="posyandu" id="posyandu" type="text"> 
						</div>
						<div class="col-lg-2 group" id="div2" style="display:none">
							<label>Nomor Posyandu</label>
							<input class="form-control numbers" name="nomor" id="nomor" type="text"> 
						</div>
                    </div>
					
					
					<div class="row">&nbsp;</div>					
                        
					<button class="btn btn--lg btn--color btn--icon">
						<span>Simpan</span>
						<i class="ui-arrow-right"></i>
					</button>
					<div class="row">&nbsp;</div>
					<div class="row">&nbsp;</div>
					<div class="row">&nbsp;</div>
					<div class="row">&nbsp;</div>
					<div class="row">&nbsp;</div>
					<div class="row">&nbsp;</div>
					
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
		$('.datepicker').pickadate({format: 'dd-mm-yyyy',hiddenName: true,selectYears:true,selectMonths:true,});
		$("#ikut").change(function(){
			if ($(this).val()=='Tidak') {
				$('#posyandu').prop('readonly', true);
				$('#posyandu').prop('required', false);
				$('#div1').hide();
				$('#div2').hide();
		} else  {
			$('#posyandu').prop('readonly', false);
			$('#posyandu').prop('required', true);
			$('#div1').show();
			$('#div2').show();
		}
		}); 
		$(".numbers").keydown(function(event){
			if (event.shiftKey == true) {
				event.preventDefault();
			}

			if ((event.keyCode >= 48 && event.keyCode <= 57) || 
				(event.keyCode >= 96 && event.keyCode <= 105) || 
				event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 37 ||
				event.keyCode == 39 || event.keyCode == 46 || event.keyCode == 190 || event.keyCode == 110) {

			} else {
				event.preventDefault();
			}

			if($(this).val().indexOf('.') !== -1 && event.keyCode == 190)
				event.preventDefault(); 
			//if a decimal has been added, disable the "."-button
		})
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