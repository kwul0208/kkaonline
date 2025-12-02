<body>
	<?php $this->load->view('sites/Loader'); ?>
	<main class="main-wrapper">
		<?php $this->load->view('sites/Navigation'); ?>

    <div class="content-wrapper oh">
		<!-- Triangle Image -->
		<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
			   viewBox="0 0 600 480" style="enable-background:new 0 0 600 480;" xml:space="preserve" class="triangle-img triangle-img--align-right">
			  <g>
				<path class="st0" d="M232.16,108.54,76.5,357.6C43.2,410.88,81.5,480,144.34,480H455.66c62.83,0,101.14-69.12,67.84-122.4L367.84,108.54C336.51,58.41,263.49,58.41,232.16,108.54Z" fill="url(#img1)" />
				<path class="st0" d="M232.16,108.54,76.5,357.6C43.2,410.88,81.5,480,144.34,480H455.66c62.83,0,101.14-69.12,67.84-122.4L367.84,108.54C336.51,58.41,263.49,58.41,232.16,108.54Z" fill="url(#triangle-gradient)" fill-opacity="0.7" />
			  </g>
			  <defs>
				<linearGradient id="triangle-gradient" y2="100%" x2="0" y1="50%" gradientUnits="userSpaceOnUse" >
				<stop offset="0" stop-color="#4C86E7"/>
				<stop offset="1" stop-color="#B939E5"/>
				</linearGradient>
			  </defs>    
		</svg>
      
		<section class="section-wrap pb-72 pb-lg-40">
			<div id="owl-banner"  class="owl-carousel owl-theme">
				<div class="item"><img class="d-block w-100" src="<?php echo base_url(); ?>assets/images/hal 1-01.jpg" alt="First slide"></div>
				<div class="item"><img class="d-block w-100" src="<?php echo base_url(); ?>assets/images/hal 1-03.jpg" alt="Third slide"></div>
			</div>
		</section>
      <!-- Greetings -->
      <section class="section-wrap pb-72 pb-lg-40">
        <div class="container">
              
          <div class="row">
            <div class="col-lg-4">
				<img src="<?php echo base_url(); ?>assets/images/family.jpeg" class="img-fluid" alt="Responsive image">
            </div>
            <div class="col-lg-8">              
				<h2 class="promo-section__title promo-section__title--boxed"><?php echo $selamat; ?>,<br>Selamat Bergabung</h2>
				<p class="promo-section__text lead">Temukan berbagai tips, solusi dalam menjadi orang tua hebat dan pantau segala aktivitas maupun kesehatan anak anda disini</p>
				<a href="<?php echo base_url(); ?>user/kka" class="btn btn--lg btn--color btn--icon">
					<span>Lanjutkan</span>
					<i class="ui-arrow-right"></i>
				  </a>
            </div>
          </div>
        </div>        
      </section> <!-- end service boxes -->
		
      
	  <section class="section-wrap bg-color">
        <div class="container">
          <div class="row">
			<div class="col-lg-4">
				<div class="feature box-shadow hover-up hover-line text-center">
					<a class="video" title="Vide UNICEF" href="<?php echo base_url(); ?>assets/images/video-unicef.mp4"><img src="<?php echo base_url(); ?>assets/images/video-unicef.png" alt="Video UNICEF"></a>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="feature box-shadow hover-up hover-line text-center">
					<a class="video" title="Vide UNICEF 2" href="<?php echo base_url(); ?>assets/images/video-unicef-2.mp4"><img src="<?php echo base_url(); ?>assets/images/video-unicef-2.png" alt="Video UNICEF 2"></a>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="feature box-shadow hover-up hover-line text-center">
					<a class="video" title="Vide UNICEF 3" href="<?php echo base_url(); ?>assets/images/video-unicef-3.mp4"><img src="<?php echo base_url(); ?>assets/images/video-unicef-3.png" alt="Video UNICEF 3"></a>
				</div>
			</div>
			
		  </div>
		</div>
	  </div>
      <!-- Testimonials -->
	  <!--
      <section class="section-wrap bg-color">
        <div class="container">
          <div class="row">
			<div class="col-lg-6">
				<div class="feature box-shadow hover-up hover-line text-center">
				<svg class="_190hxbq feature__icon">
					<use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="assets/fonts/orion-svg-sprite.svg#telephone-operator-1"></use>
                </svg>
				<h2>Konsultasi Dengan Kami</h2>
				<p>Konsultasi Dengan Pakar Terpercaya <br>Temukan setiap jawaban dari keluhan yang ditanyakan</p>
				<a href="#" class="btn btn--lg btn--color btn--icon">
					<span>Lanjutkan</span>
					<i class="ui-arrow-right"></i>
				  </a>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="feature box-shadow hover-up hover-line text-center">
				<svg class="_190hxbq feature__icon">
					<use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="assets/fonts/orion-svg-sprite.svg#smartphone-1"></use>
                </svg>
				<h2>Isi Sinta Apps Disini</h2>
				<p>Pantau tumbuh kembang putra putri anda<br>&nbsp;</p>
				<a href="<?php echo base_url(); ?>user/login" class="btn btn--lg btn--color btn--icon">
					<span>Masuk</span>
					<i class="ui-arrow-right"></i>
				</a>
				<a href="<?php echo base_url(); ?>user/register" class="btn btn--lg btn--alt-color btn--icon">
					<span>Daftar</span>
					<i class="ui-arrow-right"></i>
				</a>
				</div>
			</div>
          </div>
        </div>
      </section> 
	  -->
	  <!-- end testimonials -->

      

           
			
			<?php $this->load->view('sites/Footer'); ?>
		</div>
	</main>
	<?php $this->load->view('sites/FooterJs'); ?>
	<script>
	$('.video').magnificPopup({
  type: 'iframe',
  
  
  iframe: {
     markup: '<div class="mfp-iframe-scaler">'+
                '<div class="mfp-close"></div>'+
                '<iframe class="mfp-iframe" frameborder="0" allowfullscreen></iframe>'+
                '<div class="mfp-title">Some caption</div>'+
              '</div>'
  },
  callbacks: {
    markupParse: function(template, values, item) {
     values.title = item.el.attr('title');
    }
  }
  
  
});
</script>
</body>
</html>
