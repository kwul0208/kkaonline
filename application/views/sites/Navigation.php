<!-- Navigation -->
		<header class="nav">
		  <div class="nav__holder nav--sticky">
			<div class="container-fluid container-semi-fluid nav__container">
			  <div class="flex-parent">

				<div class="nav__header">
				  <!-- Logo -->
				   	<div class="divlogo">
							<a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo-small.png" style="height:40px" class="logo__image"></a>
							<div class="logo__text">
								KKA ONLINE<br>
								<div class="title-loader">KARTU KEMBANG ANAK</div>
							</div>
					</div>

				  <!-- Mobile toggle -->
				  <button type="button" class="nav__icon-toggle" id="nav__icon-toggle" data-toggle="collapse" data-target="#navbar-collapse">
					<span class="sr-only">Toggle navigation</span>
					<span class="nav__icon-toggle-bar"></span>
					<span class="nav__icon-toggle-bar"></span>
					<span class="nav__icon-toggle-bar"></span>
				  </button> 
				</div>                      

				<!-- Navbar -->
				<nav id="navbar-collapse" class="nav__wrap collapse navbar-collapse">
				  <ul class="nav__menu">
					<li>
					  <a href="<?php echo base_url();?>"><i class="ti-home"></i> Beranda</a>
					</li>
					<li class="nav__dropdown">
					  <a href="#"><i class="ti-mobile"></i> Layanan</a>
					  <i class="ui-arrow-down nav__dropdown-trigger"></i>
					  <ul class="nav__dropdown-menu">
						<li><a href="<?php echo base_url(); ?>user/kka"><i class="ti-mobile"></i> Kartu Kembang Anak</a></li>
						<!--<li><a href="<?php echo base_url(); ?>user/ppa"><i class="ti-mobile"></i> Pemantauan Pertumbuhan Anak</a></li>
						<li><a href="<?php echo base_url(); ?>kuis/kehamilan">Kuis Kehamilan</a></li>
						<li><a href="<?php echo base_url(); ?>kuis/laktasi">Kuis Laktasi</a></li>
						<li><a href="<?php echo base_url(); ?>kuis/gizi">Kuis Gizi</a></li>
						<li><a href="<?php echo base_url(); ?>kuis/pengasuhan">Kuis Pengasuhan</a></li>
						<li><a href="<?php echo base_url(); ?>kuis/stunting">Kuis Pengetahuan dasar stunting</a></li>-->
					  </ul>
					</li>
					<!--
					<li class="nav__dropdown">
					  <a href="<?php echo base_url(); ?>berita/index"><i class="ti-world"></i> Berita</a>
					  <i class="ui-arrow-down nav__dropdown-trigger"></i>
					  <ul class="nav__dropdown-menu">
						<li><a href="">Berita #1</a></li>
						<li><a href="">Berita #1</a></li>
					  </ul>
					</li>
					-->
					<li>
					  <a href="<?php echo base_url(); ?>about/bkb"><i class="ti-map-alt"></i> Basis Wilayah</a>
					</li>
					<li>
					  <a href="<?php echo base_url(); ?>about/kka"><i class="ti-pie-chart"></i> Data BKB</a>
					</li>
					<!--
					<li class="nav__dropdown">
					  <a href="#"><i class="ti-pie-chart"></i> Data BKB</a>
					  <i class="ui-arrow-down nav__dropdown-trigger"></i>
					  <ul class="nav__dropdown-menu">
						<li><a href="<?php echo base_url(); ?>about/report1">Berdasarkan Identitas dan Informasi Kelompok Kegiatan</a></li>
						<li><a href="<?php echo base_url(); ?>about/report2">Berdasarkan Materi dan Sarana yang dimiliki</a></li>
						<li><a href="<?php echo base_url(); ?>about/report3">Jumlah Kader dan Anggota</a></li>
						<!--<li style="border-top:1px solid #cfcfcf"><a href="">Jumlah BKB yang melakukan Penyuluhan</a></li>
						<li><a href="<?php echo base_url(); ?>about/report4">Jumlah Keluarga Anggota BKB hadir pertemuan Penyuluhan</a></li>
						<li><a href="<?php echo base_url(); ?>about/report5">Jumlah Keluarga hadir pertemuan Penyuluhan BKB</a></li>
						<li><a href="<?php echo base_url(); ?>about/report6">Jumlah Keluarga memiliki Baduta yang terpapar promosi 1000 HPK</a></li>
						<li><a href="<?php echo base_url(); ?>about/report7">Jumlah Kegiatan Proyek Perubahan Nasional</a></li>
						<li><a href="<?php echo base_url(); ?>about/report8">Jumlah Peserta Kegiatan Sosialisasi Proyek Perubahan Nasional</a></li>
					  	-->
					<!--
					  </ul>
					</li>
					-->
					<li>
					  <a href="<?php echo base_url(); ?>about/index"><i class="ti-help"></i> Tentang Kami</a>
					</li>
					<?php if( !$this->session->userdata('isLoggedIn') ) {?>
					<li>
					  <a href="<?php echo base_url(); ?>user/login"><i class="ti-lock"></i> Masuk</a>
					</li>
					<?php } else { ?>
						<li  class="nav__dropdown"><a href="#"><i class="ti-settings"></i> <?php echo $this->session->userdata('fullName'); ?></a>
						<i class="ui-arrow-down nav__dropdown-trigger"></i>
						  <ul class="nav__dropdown-menu">
							<li><a href="<?php echo base_url(); ?>user/profile"><i class="ti-user"></i> Profile</a></li>
							<li><a href="<?php echo base_url(); ?>user/ubahpwd"><i class="ti-unlock"></i> Ubah Password</a></li>
							<li><a href="<?php echo base_url(); ?>login/logout"><i class="ti-power-off"></i> Keluar</a></li>
						  </ul>
						</li>
					<?php } ?>
				  </ul> <!-- end menu -->
				</nav> <!-- end nav-wrap -->
   
			
			  </div> <!-- end flex-parent -->
			</div> <!-- end container -->

		  </div>
		</header> <!-- end navigation -->