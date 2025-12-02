<body>
	<?php $this->load->view('sites/Loader'); ?>
	<main class="main-wrapper">    
	<section class="section-wrap" style="margin-top:-50px">
        <div class="container">
			<?php echo $this->session->flashdata('response'); ?>
			<?php if ($action=='about' && $tokenval==TOKEN_KKAONLINE){ ?>
          	<!-- Page Title -->
              <section class="page-title text-center">
                <div class="container">
                  <div class="page-title__holder">
                    <h1 class="page-title__title">Tentang Kami</h1>
                    <p class="page-title__subtitle">KKA ialah kartu yang di gunakan untuk memantau kegiatan asuh orang tua / ibu dan tumbuh kembang anak. Orang tua/ibu dapat memantau tumbuh kembang anak, membimbing serta membina anaknya dengan cara asah,asih dan asuh sesuai dengan tingkat perkembangan umur anak.</p>
                  </div>
                </div>
              </section> <!-- end page title -->
              <!-- Benefits -->
      <section class="section-wrap">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-10">
              <div class="benefits box-shadow-large offset-top-171">
                <h3 class="benefits__title">Manfaat KKA</h3>
                <div class="row">
                  <div class="col-lg-6">
                    <ul class="benefits__list">
                      <li class="benefits__item">
                        <i class="ui-check benefits__item-icon"></i>
                        <span class="benefits__item-title">Bagi orang tua / ibu, Orang tua/ibu dapat memantau tumbuh kembang anak, membimbing serta membina anaknya dengan cara asah,asih dan asuh sesuai dengan tingkat     perkembangan umur anak.</span>
                      </li>
                      <li class="benefits__item">
                        <i class="ui-check benefits__item-icon"></i>
                        <span class="benefits__item-title">Bagi anak, Anak diharapkan dapat tumbuh kembang secara optimal</span>
                      </li>
                    </ul>
                  </div>
                  <div class="col-lg-6">
                    <ul class="benefits__list">
                      <li class="benefits__item">
                        <i class="ui-check benefits__item-icon"></i>
                        <span class="benefits__item-title">Bagi Kader, Kader dapat dengan mudah melakukan penyuluhan.</span>
                      </li>
                      
                    </ul>
					
                  </div>
				  <?php
				  if (!empty($this->input->get('userid'))){
					// saved data
					$sql="SELECT * FROM users WHERE id='".$this->input->get('userid')."'";
					$cn=$this->db->query($sql);
					$rw=$cn->row_array();
				  ?>
				  <div class="col-lg-12"><h3 class="benefits__title">Apakah aplikasi ini bermanfaat ?</h3>
							<div class="switchs">	
											<input type="radio" name="ckstatus" id="yes" <?php if ($rw['isBerguna']=='0') echo 'checked';  ?>  value="0">
											<label for="yes">Tidak</label>
											<input type="radio" name="ckstatus" id="no" <?php if ($rw['isBerguna']=='1') echo 'checked';  ?> value="1">
											<label for="no">Ya</label>
											<span class="switchFilter"></span>
							</div>
				  </div>
				  <div class="col-lg-12"><h3 class="benefits__title">Berikan rating applikasi ini</h3>
							<div class="stars">
							  <form action="">
								<input class="star star-5" id="star-5" type="radio" value="5" <?php if ($rw['rating']=='5') echo 'checked';  ?> name="star"/>
								<label class="star star-5" for="star-5"></label>
								<input class="star star-4" id="star-4" type="radio" value="4" <?php if ($rw['rating']=='4') echo 'checked';  ?> name="star"/>
								<label class="star star-4" for="star-4"></label>
								<input class="star star-3" id="star-3" type="radio" value="3" <?php if ($rw['rating']=='3') echo 'checked';  ?> name="star"/>
								<label class="star star-3" for="star-3"></label>
								<input class="star star-2" id="star-2" type="radio" value="2" <?php if ($rw['rating']=='2') echo 'checked';  ?> name="star"/>
								<label class="star star-2" for="star-2"></label>
								<input class="star star-1" id="star-1" type="radio" value="1" <?php if ($rw['rating']=='1') echo 'checked';  ?> name="star"/>
								<label class="star star-1" for="star-1"></label>
							  </form>
							</div>
				  </div>
				  <?php } ?>
                </div>
              </div>
            </div>            
          </div>
        </div>
      </section> <!-- end benefits -->
	  
        <style>
				@import url(//netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css);
				div.stars {
					position: relative;
					display: inline-block;
					left: 35%;
					right: auto;
}

input.star { display: none; }

label.star {
  float: right;
  padding: 10px;
  font-size: 36px;
  color: #444;
  transition: all .2s;
}

input.star:checked ~ label.star:before {
  content: '\f005';
  color: #FD4;
  transition: all .25s;
}

input.star-5:checked ~ label.star:before {
  color: #FE7;
  text-shadow: 0 0 20px #952;
}

input.star-1:checked ~ label.star:before { color: #F62; }

label.star:hover { transform: rotate(-15deg) scale(1.3); }

label.star:before {
  content: '\f006';
  font-family: FontAwesome;
}
				  	.big{
						font-size:40px;
					}
					.switchFilter {
					  width: 0;
					  display: inline-block;
					  background-color: #DB6576;
					  position: absolute;
					  left: 0;
					  opacity: 0;
					  top: 0;
					  bottom: 0;
					  z-index: -1;
					  -webkit-transition: all 0.4s cubic-bezier(0, 0, 0.25, 1);
					  -moz-transition: all 0.4s cubic-bezier(0, 0, 0.25, 1);
					  transition: all 0.4s cubic-bezier(0, 0, 0.25, 1);
					}

					.switchs label {
					  cursor: pointer;
					  text-transform: uppercase;
					  border: 1px solid #3D4349;
					  width: 85px;
					  padding: 15px 0;
					  text-align: center;
					  display: inline-block;
					  -webkit-transition: all 0.4s;
					  -moz-transition: all 0.4s;
					  transition: all 0.4s;
					  margin-right: 10px;
					}

					.switchs {
					  position: relative;
					  display: inline-block;
					  left: 50%;
					  right: auto;
					  -webkit-transform: translateX(-50%);
					  -moz-transform: translateX(-50%);
					  -ms-transform: translateX(-50%);
					  -o-transform: translateX(-50%);
					  transform: translateX(-50%);
					  z-index: 1;
					  /*margin: 2em 0;*/
					}
					.switchs input[type="radio"] {
					  visibility: hidden;
					  position: absolute;
					  height: 100%;
					}
					.switchs input[type="radio"]#yes:checked ~ label[for="yes"] {
					  color: white;
					  border: 1px solid #DB6576;
					}
					.switchs input[type="radio"]#yes:checked ~ .switchFilter {
					  left: 0;
					  opacity: 1;
					  width: 87px;
					}
					.switchs input[type="radio"]#no:checked ~ label[for="no"] {
					  color: white;
					  border: 1px solid #008000;
					  background-color:#008000;
					}
					.switchs input[type="radio"]#no:checked ~ .switchFilter {
					  left: 98px;
					  width: 85px;
					  opacity: 1;
					}
					
				  </style>   
			<?php } ?>
		</div>
      </section>
	</main>
	<?php $this->load->view('sites/FooterJs'); ?>
	<script>
	$('input[type=radio][name=ckstatus]').change(function() {
		$.ajax({
				url: "<?php echo base_url(); ?>mobile/simpanManfaat",
				data: "value="+this.value+"&userid=<?php echo $this->input->get('userid'); ?>",
				cache: false,
				success: function(data){
					
					
				}
			});
	});
	$('input[type=radio][name=star]').change(function() {
		$.ajax({
				url: "<?php echo base_url(); ?>mobile/simpanRating",
				data: "value="+this.value+"&userid=<?php echo $this->input->get('userid'); ?>",
				cache: false,
				success: function(data){
					
					
				}
			});
	});
	</script>
</body>
</html>