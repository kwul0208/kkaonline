    <section class="section-wrap" style="padding-top:150px">
        <div class="container">
		<?php echo $this->session->flashdata('response'); ?>
          <div class="row card-row">
			<div class="col-lg-12">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="regform" method="post" action="<?php echo base_url() ?>user/subahPwd">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('register'); ?>"/>
					<h3 class="box-title m-b-20">Ubah Password</h3>
					<div class="mt-8"><hr><div class="mt-8">
					<div class="row">
						<div class="col-lg-6 group">
							<label>Password</label>
							<input class="form-control" name="pwd" id="pwd" type="password" required=""> 
						</div>
						<div class="col-lg-6 group">
							<label>Confirm Password</label>
							<input class="form-control" name="cpwd" id="cpwd" type="password" required=""> 
						</div>
                    </div> 
                    </div>
					 
					<div class="row">&nbsp;</div>					
                        
					<button class="btn btn--lg btn--color btn--icon">
						<span>Ubah</span>
						<i class="ui-arrow-right"></i>
					</button>
					
				</form>  
				</div>
			</div>
			
          </div>
        </div>
      </section>