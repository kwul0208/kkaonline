<section class="section-wrap" style="padding-top:150px">
        <div class="container">
			<?php echo $this->session->flashdata('response'); ?>
          <div class="row card-row">
			<div class="col-lg-4">
				<div class="feature box-shadow hover-up hover-line text-left">
				<form class="form-horizontal form-material" id="loginform" method="post" action="<?php echo base_url() ?>login/authUser">
					<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('sig_in'); ?>"/>
					<h3 class="box-title m-b-20">Sign In</h3>
                        <div class="form-group ">
                            <div class="col-xs-12">
								<label>Email/No HP</label>
                                <input class="form-control" name="email" type="text" required=""> </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
								<label>Password</label>
                                <input class="form-control" name="pwd" type="password" required=""> </div>
                        </div>
                        
					<button class="btn btn--lg btn--color btn--icon">
						<span>Masuk</span>
						<i class="ui-arrow-right"></i>
					</button>
					<div class="form-group m-b-0 mt-8">
                            <div class="col-sm-12 text-left">
                                Belum punya akun ? <a href="<?php echo base_url(); ?>user/register" class="text-info m-l-5"><b>Daftar</b></a>
                            </div>
							<div class="col-sm-12 text-left">
                                Lupa password ? <a href="<?php echo base_url(); ?>user/forgetpwd" class="text-info m-l-5"><b>Ingatkan</b></a>
                            </div>
                    </div>
				</form>  
				</div>
			</div>
			<div class="col-lg-8" align="center">
				<h3 class="box-title m-b-20">Pemantauan Perkembangan Anak</h3>
				<div align="center">
				<img src="<?php echo base_url(); ?>assets/images/kembanganak.png" class="banner">
				</div>
			</div>
			
          </div>
        </div>
      </section>
	  <style>
		.banner{
			border-radius:10px
		}
	  </style>