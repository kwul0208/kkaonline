<section class="section-wrap pb-72 pb-lg-40">
        <div class="container">
            <?php echo $this->session->flashdata('response'); ?>  
			<div class="row">
            <div class="col-lg-4">
				<img src="<?php echo base_url(); ?>assets/images/family.jpeg" class="img-fluid" alt="PEMANTAUAN PERTUMBUHAN ANAK">
            </div>
            <div class="col-lg-8">              
				<h2 class="promo-section__title promo-section__title--boxed">PPA</h2>
				<p class="promo-section__text lead">PEMANTAUAN PERTUMBUHAN ANAK</p>
				<a href="<?php echo base_url(); ?>user/tambahkka?kat=ppa" class="btn btn--lg btn--color btn--icon">
					<span>Tambah Data Anak</span>
					<i class="ui-arrow-right"></i>
				</a>
				<div class="row pt-24"></div>
				<div class="row">
					<?php
						// looping anak
						$sql="SELECT a.*,TIMESTAMPDIFF(MONTH, birthdate, now() ) umur,CASE WHEN jenis_kelamin='Pria' THEN '#man-1' ELSE '#woman-1' END icons FROM children a 
								WHERE user_id='".$this->session->userdata('id')."' ORDER BY birthdate";
						$cn = $this->db->query($sql);
						foreach ($cn->result() as $rw){
					?>
					<div class="col-lg-4">
					  <div class="feature box-shadow hover-up hover-line">
						<svg class="_190hxbq feature__icon">
							<use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="<?php echo base_url(); ?>assets/fonts/orion-svg-sprite.svg<?php echo $rw->icons; ?>"></use>
						</svg>
						<h4 class="feature__title"><?php echo $rw->name; ?></h4>
						<p class="feature__text">Umur <?php echo $rw->umur; ?> Bulan</p>
						<a href="<?php echo base_url(); ?>user/detilppa?hid=<?php echo md5($rw->id); ?>" class="pricing__button btn btn--lg btn--color"><span>Detil</span></a>
					  </div>
					</div>
						<?php } ?>
				</div>	
            </div>
          </div>
        </div>        
      </section>