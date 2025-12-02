<aside class="left-sidebar">
	<div class="d-flex no-block nav-text-box align-items-center">
		<span><img src="<?php echo base_url(); ?>assets/images/logo.png" alt="<?php echo APP_SHORT_TITLE ?>" class="logo"></span>
		<a class="nav-lock waves-effect waves-dark ml-auto hidden-md-down" href="javascript:void(0)"><i class="mdi mdi-toggle-switch"></i></a>
		<a class="nav-toggler waves-effect waves-dark ml-auto hidden-sm-up" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
	</div>
	<!-- Sidebar scroll-->
	<div class="scroll-sidebar">
		<!-- Sidebar navigation-->
		<nav class="sidebar-nav">
			<ul id="sidebarnav">
				<li> <a class="waves-effect waves-dark" href="<?php echo base_url(); ?>admin/show_main" aria-expanded="false"><i class="icon-speedometer"></i>Beranda </a>
				</li>
				<?php if ($this->session->userdata('authAdmin')=='Super Administrator'){ ?>
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-grid2"></i><span class="hide-menu">Master</span></a>
					<ul aria-expanded="false" class="collapse">
						<li><a href="<?php echo base_url(); ?>master/admin">Admin <i class="mdi mdi-account-star"></i></a></li>
						<li><a href="<?php echo base_url(); ?>master/users">User KKA Online <i class="ti-user"></i></a></li>
						<li><a href="<?php echo base_url(); ?>master/tugasp">Tabel KKA<i class="ti-panel"></i></a></li>
					</ul>
				</li>
				
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-accordion-merged"></i><span class="hide-menu">Report</span></a>
					<ul aria-expanded="false" class="collapse">
						<li><a href="<?php echo base_url(); ?>admin/rptkka">Rekapitulasi pengisian KKA Nasional <i class="ti-list"></i></a></li>
						<li><a href="<?php echo base_url(); ?>admin/rptkeluarga">Daftar Keluarga yang mengisi KKA Online <i class="ti-list"></i></a></li>
						<li><a href="<?php echo base_url(); ?>admin/rptkalender">Daftar Keluarga yang mengisi Kalender Pengasuhan <i class="ti-list"></i></a></li>
						<li><a href="<?php echo base_url(); ?>admin/rptbalita">Daftar Pengukuran Balita<i class="ti-list"></i></a></li>
						<li><a href="<?php echo base_url(); ?>admin/rptbalitadaftar">Daftar Balita berdasarkan status gizi<i class="ti-list"></i></a></li>
						<li><a href="<?php echo base_url(); ?>admin/rptbalitarekap">Rekap Balita berdasarkan status gizi<i class="ti-list"></i></a></li>
						<li><a href="<?php echo base_url(); ?>admin/rptuser">Rekap User<i class="ti-list"></i></a></li>
					</ul>
				</li>
				<?php } ?>
				<?php if ($this->session->userdata('authAdmin')=='Admin Provinsi'){ ?>
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-grid2"></i><span class="hide-menu">Master</span></a>
					<ul aria-expanded="false" class="collapse">
						<li><a href="<?php echo base_url(); ?>master/users">User KKA Online <i class="ti-user"></i></a></li>
					</ul>
				</li>
				
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-accordion-merged"></i><span class="hide-menu">Report</span></a>
					<ul aria-expanded="false" class="collapse">
						<li><a href="<?php echo base_url(); ?>admin/rptkka">Rekapitulasi pengisian KKA Nasional <i class="ti-list"></i></a></li>
						<li><a href="<?php echo base_url(); ?>admin/rptkeluarga">Daftar Keluarga yang mengisi KKA Online <i class="ti-view-list-alt"></i></a></li>
						<li><a href="<?php echo base_url(); ?>admin/rptkalender">Daftar Keluarga yang mengisi Kalender Pengasuhan <i class="ti-layout"></i></a></li>
					</ul>
				</li>
				<?php } ?>
				
				<li class="nav-small-cap"></li>

				<li> <a class="waves-effect waves-dark" href="<?php echo base_url(); ?>login/signout" aria-expanded="false"><i class="mdi mdi-login"></i><span class="hide-menu">Log Out</span></a></li>

				<li class="nav-small-cap"></li>
			</ul>
		</nav>
		<!-- End Sidebar navigation -->
	</div>
	<!-- End Sidebar scroll-->
</aside>
