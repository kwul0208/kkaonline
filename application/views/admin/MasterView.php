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
				<?php if($action=='admin') $this->load->view('admin/AdminView'); ?>
                <?php if($action=='kategori') $this->load->view('admin/KategoriView'); ?>                
                <?php if($action=='tugasp') $this->load->view('admin/TugasView'); ?>     
                <?php if($action=='users') $this->load->view('admin/UserView'); ?>   
                <?php if($action=='penilai') $this->load->view('admin/PenilaiView'); ?>
                <?php if($action=='bantuan') $this->load->view('admin/BantuanView'); ?>                
            </div>
        </div>
        <?php $this->load->view('admin/FooterInc'); ?>
		<?php $this->load->view('admin/Footer'); ?>
    </div>
</body>

</html>