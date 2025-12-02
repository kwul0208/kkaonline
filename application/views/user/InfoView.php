<section class="section-wrap pb-72 pb-lg-40">
        <div class="container">
              
          <div class="row">
            <div class="col-lg-4">
				<img src="<?php echo base_url(); ?>assets/images/family.jpeg" class="img-fluid" alt="Responsive image">
            </div>
            <div class="col-lg-8">              
				<h2 class="promo-section__title promo-section__title--boxed"><?php echo $selamat; ?>,<br>Selamat Bergabung</h2>
				<?php echo $this->session->flashdata('response'); ?>
				<a href="<?php echo base_url(); ?>user/login" class="btn btn--lg btn--color btn--icon">
					<span>Masuk</span>
					<i class="ui-arrow-right"></i>
				  </a>
            </div>
          </div>
        </div>        
      </section> <!-- end service boxes -->