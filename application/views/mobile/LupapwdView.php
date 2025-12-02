    <section class="section-wrap" style="padding-top:150px">
        <div class="container">
		<?php echo $this->session->flashdata('response'); ?>
          <div class="row card-row">
			<div class="col-lg-12">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>user/resetPwd">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
					<h3 class="box-title m-b-20">Lupa Password</h3>
					<span>Masukkan email anda, akan dikirimkan tautan untuk mereset password.</span>
					<div class="mt-8"><hr><div class="mt-8">
					
					<div class="row">						
						<div class="col-lg-4 group">
							<label>Email</label>
							<input class="form-control" name="email" id="email" type="text" required=""> 
						</div>
                    </div>
					<div class="row">&nbsp;</div>					
                        
					<button class="btn btn--lg btn--color btn--icon">
						<span>Kirim</span>
						<i class="ui-arrow-right"></i>
					</button>
					
				</form>  
				</div>
			</div>
			
          </div>
        </div>
      </section>