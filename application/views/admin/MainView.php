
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
                <div class="row page-titles">
                    <div class="col-md-5 align-self-center">
                        <h4 class="text-themecolor">Beranda</h4>
                    </div>
                </div>
                <?php echo $this->session->flashdata('response'); ?>	
                
                            
            </div>
        </div>
        <?php $this->load->view('admin/FooterInc'); ?>
		<?php $this->load->view('admin/Footer'); ?>
    </div>
</body>

</html>