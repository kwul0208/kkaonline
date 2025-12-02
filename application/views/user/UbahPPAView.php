    <section class="section-wrap" style="padding-top:150px">
        <div class="container">
		<?php echo $this->session->flashdata('response'); ?>
          <div class="row card-row">
			<div class="col-lg-12">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>user/stambahppa">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
					<input type="hidden" name="childid" value="<?php echo $this->input->get('childid'); ?>"/>
					<input type="hidden" name="hid" value="<?php echo $this->input->get('hid'); ?>"/>
					<h3 class="box-title m-b-20">Data Pengukuran | <?php echo $rw['name']; ?></h3>
					<div class="mt-8"><hr><div class="mt-8">
					<div class="row">
						<div class="col-lg-3 group">
							<label>Tanggal Pengukuran</label>
							<input class="form-control datepicker" name="tgl" id="tgl" type="text" required="" value="<?php echo $this->ReferensiModel->YMDtoDMY($row['tgl_pengukuran']); ?>"> 
						</div>
						<div class="col-lg-3 group">
							<label>Berat Badan (Kg)</label>
							<input class="form-control numbers" name="berat" id="berat" type="text" required="" value="<?php echo $row['berat']; ?>"> 
						</div>
						<div class="col-lg-3 group">
							<label>Panjang Badan (Cm)</label>
							<input class="form-control numbers" name="tinggi" id="tinggi" type="text" required="" value="<?php echo $row['tinggi']; ?>"> 
						</div>
						
						
                    </div> 
					<div class="row">
						
						<div class="col-lg-3 group">
							<label>Cara Ukur Tinggi Badan</label>
							<?php
								
								$list=array("Berdiri","Terlentang");
								$this->ReferensiModel->LoadList($list,$list,'cara',$row['cara_ukur'],'class="form-control" required','');
							?>	
						</div>
						<div class="col-lg-3 group">
							<label>Pengisian Melalui</label>
							<?php
								$list=array("KMS/Posyandu","Dilakukan sendiri");
								$this->ReferensiModel->LoadList($list,$list,'pengisian',$row['pengisian'],'class="form-control" required','');
							?>	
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
					
				</form>  
				</div>
			</div>
			
          </div>
        </div>
      </section>
	  