<body class="skin-blue fixed-layout lock-nav">
   <?php $this->load->view('admin/Loader'); ?>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <?php $this->load->view('admin/TopBar'); ?>
        <?php $this->load->view('admin/LeftNav'); ?>
        
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php echo $this->session->flashdata('response'); ?>			
				<?php if($action=='rptkka') $this->load->view('admin/ReportKKAView'); ?>           
                <?php if($action=='rptkeluarga') $this->load->view('admin/ReportKeluargaView'); ?>           
                <?php if($action=='rptbalita') $this->load->view('admin/ReportBalitaView'); ?>           
                <?php if($action=='rptbalitadaftar') $this->load->view('admin/ReportBalitaDaftarView'); ?>           
                <?php if($action=='rptbalitarekap') $this->load->view('admin/ReportBalitaRekapView'); ?>  
                <?php if($action=='rptuser') $this->load->view('admin/ReportUserView'); ?>  
            </div>
        </div>
        <?php $this->load->view('admin/FooterInc'); ?>
		<?php $this->load->view('admin/Footer'); ?>
    </div>
</body>

</html>