<?php 
$data['judulpage']['title'] = 'Log In';
$this->load->view('admin/HeaderHome',$data);
?>
<body class="skin-default card-no-border">
   <?php $this->load->view('admin/Loader'); ?>
    <section id="wrapper">
        <div class="login-register">
            <div class="login-box card">
                <div class="card-body">
                    <form class="form-horizontal form-material" id="loginform" method="post" action="<?php echo base_url() ?>login/authLogin">
						<input type="hidden" name="csrf_token" value="<?php echo $this->UserModel->generateToken('sig_in'); ?>"/>
						<img src="<?php echo base_url(); ?>assets/images/logo.png" alt="logo" width="150">			
                        <h3 class="box-title m-b-20">KKA Online</h3>
						<?php echo $this->session->flashdata('response'); ?>
                        <div class="form-group ">
                            <div class="col-xs-12">
                                <input class="form-control" type="text" name="username" required="" placeholder="Username"> </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="password" name="password" required="" placeholder="Password"> </div>
                        </div>
						<div class="form-group ">
                            <div class="col-xs-12">
                                <input class="form-control" type="text" name="user-captcha" required="" placeholder="Captcha"> </div>
                        </div>
                       <div class="form-group ">
							<label class="form-label">Tulis karakter yang terdapat pada gambar di bawah</label>
							<img id="captcha" src="<?php echo base_url();?>index.php/login/securimage" alt="CAPTCHA Image" />
							<br>
							<a href="#" onclick="document.getElementById('captcha').src =  '<?php echo base_url();?>index.php/login/securimage?' + Math.random(); return false;"> [ Ganti gambar ]</a>
						</div>
                        <div class="form-group text-center">
                            <div class="col-xs-12 p-b-20">
                                <button class="btn btn-block btn-lg btn-info btn-rounded" type="submit">Log In</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <?php $this->load->view('admin/Footer'); ?>
    <script type="text/javascript">
    $(function() {
        $(".preloader").fadeOut();
    });
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    // ============================================================== 
    // Login and Recover Password 
    // ============================================================== 
    $('#to-recover').on("click", function() {
        $("#loginform").slideUp();
        $("#recoverform").fadeIn();
    });
    </script>
</body>
</html>