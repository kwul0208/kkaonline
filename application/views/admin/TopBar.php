<header class="topbar">
	<nav class="navbar top-navbar navbar-expand-md navbar-dark">
		<!-- ============================================================== -->
		<!-- Logo -->
		<!-- ============================================================== -->
		<div class="navbar-header">
			<a class="navbar-brand" href="index.html">
				<!-- Logo icon --><b>
					<!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
					<!-- Dark Logo icon -->
					<img src="<?php echo base_url(); ?>assets/images/logo.png" alt="homepage" class="dark-logo" />
					<!-- Light Logo icon -->
				</b>
				<!--End Logo icon -->
				<!-- Logo text -->
				<span>
					<img src="<?php echo base_url(); ?>assets/images/logo-light.png" alt="<?php echo APP_SHORT_TITLE ?>" class="light-logo logo" style="display:none" /></span> </a>
		</div>
		<!-- ============================================================== -->
		<!-- End Logo -->
		<!-- ============================================================== -->
		<div class="navbar-collapse">
			<!-- ============================================================== -->
			<!-- toggle and nav items -->
			<!-- ============================================================== -->
			<ul class="navbar-nav mr-auto">
				<!-- This is  -->
				<li class="nav-item hidden-sm-up"> <a class="nav-link nav-toggler waves-effect waves-light" href="javascript:void(0)"><i class="ti-menu"></i></a></li>
				
			</ul>
			<ul class="navbar-nav my-lg-0">
				<!-- ============================================================== -->
				<!-- mega menu -->
				<!-- ============================================================== -->
				<li class="nav-item dropdown mega-dropdown"> <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="ti-layout-width-default"></i></a>
					
				</li>
				<!-- ============================================================== -->
				<!-- End mega menu -->
				<!-- ============================================================== -->
				<!-- ============================================================== -->
				<!-- User profile and search -->
				<!-- ============================================================== -->
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo base_url().'assets/images/admin.png'; ?>" alt="<?php echo $this->session->userdata('fullNameAdmin'); ?>" class="img-circle" width="30"></a>
					<div class="dropdown-menu dropdown-menu-right user-dd animated flipInY">
						<span class="with-arrow"><span class="bg-primary"></span></span>
						<div class="d-flex no-block align-items-center p-15 bg-primary text-white m-b-10">
							<div class=""><img src="<?php  echo base_url().'assets/images/admin.png'; ?>" alt="<?php echo $this->session->userdata('fullNameAdmin'); ?>" class="img-circle" width="60"></div>
							<div class="m-l-10">
								<h4 class="m-b-0"><?php echo $this->session->userdata('fullNameAdmin'); ?></h4>
								<p class=" m-b-0"><?php echo $this->session->userdata('BiroName');?> </p>
							</div>
						</div>
						<a class="dropdown-item" href="javascript:void(0)"><i class="ti-user m-r-5 m-l-5"></i> My Profile</a>
						<a class="dropdown-item" href="<?php echo base_url(); ?>login/signout"><i class="fa fa-power-off m-r-5 m-l-5"></i> Logout</a>
					</div>
				</li>

			</ul>
		</div>
	</nav>
</header>
