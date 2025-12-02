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
		<?php if ($action=='login') $this->load->view('user/LoginView'); ?>
		<?php if ($action=='register') $this->load->view('user/RegisterView'); ?>
		<?php if ($action=='info') $this->load->view('user/InfoView'); ?>		
		<?php if ($action=='profile') $this->load->view('user/ProfileView'); ?>		
		<?php if ($action=='ubahpwd') $this->load->view('user/UbahPwdView'); ?>		
		<?php if ($action=='kka') $this->load->view('user/KKAView'); ?>
		<?php if ($action=='ppa') $this->load->view('user/PPAView'); ?>
		<?php if ($action=='tambahkka') $this->load->view('user/TambahKKAView'); ?>		
		<?php if ($action=='detilkka') $this->load->view('user/DetilKKAView'); ?>		
		<?php if ($action=='detilppa') $this->load->view('user/DetilPPAView'); ?>		
		<?php if ($action=='tambahppa') $this->load->view('user/TambahPPAView'); ?>		
		<?php if ($action=='editppa') $this->load->view('user/UbahPPAView'); ?>
		<?php if ($action=='forgetpwd') $this->load->view('user/LupapwdView'); ?>		
		<?php if ($action=='linkreset') $this->load->view('user/ResetpwdView'); ?>		

           
			
		<?php $this->load->view('sites/Footer'); ?>
		</div>
		</div>
	</main>
	<?php $this->load->view('sites/FooterJs'); ?>
	
	<?php if ($action=='kka'){?>
	<script>
	$(".delanak").click(function(e){
			var hid = $(this).data("hid");
			e.preventDefault();
		 	Swal.fire({
                title: 'Yakin akan menghapus ?',
                text: "Data yang dihapus tidak bisa dikembalikan lagi.",
                type: 'warning',
                showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#FF586B',
				confirmButtonText: 'Ya, hapus saja.',
				cancelButtonText: 'Batal',
				confirmButtonClass: 'btn btn-success mr-5',
				cancelButtonClass: 'btn btn-danger',
				buttonsStyling: true,
				reverseButtons:true,
            }).then((result) => {
				if (result.value) {
					$('.loader-mask').show();
					$('.loader').show();
					$.ajax({
						url: "<?php echo base_url(); ?>user/del_anak",
						data: "hid=" + hid,
						cache: false,
						method: 'post',
						success: function(data) {
							//alert(data);
							location.reload();
						}
					})
				}
            })	
		})
	</script>
	<?php } ?>
	<?php if ($action=='detilkka' && $this->input->get('tab')=='chart'){?>
	<script src="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-base.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-ui.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-exports.min.js"></script>
	<link href="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-ui.min.css" type="text/css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-font.min.css" type="text/css" rel="stylesheet">
	<script>
	<?php if ($this->input->get('type')=='chart2'){ ?>
	anychart.onDocumentReady(function () {
      // create data set on our data
      var dataSet = anychart.data.set(getData());

      // map data for the first series, take x from the zero column and value from the first column of data set
      var firstSeriesData = dataSet.mapAs({ x: 0, value: 1 });
	  
	 

      // map data for the second series, take x from the zero column and value from the second column of data set
    //  var secondSeriesData = dataSet.mapAs({ x: 0, value: 2 });

      // map data for the third series, take x from the zero column and value from the third column of data set
      //var thirdSeriesData = dataSet.mapAs({ x: 0, value: 3 });

      // create line chart
      var chart = anychart.line();

      // turn on chart animation
      chart.animation(true);
	  
	   // Set width bound
		chart.width('1158');

		// Set height bound
		chart.height('600');

      // set chart padding
      //chart.padding([top, right, bottom, left]);
	  //chart.padding([90, 395, 114, 365]);
	  //chart.padding([72, 295, 94, 282]);
	  //chart.padding([72]);
	  
	  var padding = chart.padding();

		padding.top(107);
		padding.left(515);
		padding.bottom(100);
		padding.right(510);
	  
	  // enable major grids
	  /*
		chart.xGrid().enabled(true);
		chart.yGrid().enabled(true);
		// enable minor grids
		chart.xMinorGrid().enabled(true);
		chart.yMinorGrid().enabled(true);
		*/
		
      // turn on the crosshair
      chart.crosshair().enabled(true).yLabel(false).yStroke(null);

      // set tooltip mode to point
      chart.tooltip().positionMode('point');
		
	  chart.yScale().maximum(66);
      chart.yAxis().ticks().position("outside");
	  chart.yScale().ticks().allowFractional(false);
	  chart.yScale().minimum(39.0)

	  
	  var xAxis = chart.xAxis();
	  xAxis.enabled(false);
	  var yAxis = chart.yAxis();
	  yAxis.enabled(false);

      // set yAxis title
     // chart.yAxis().title('Number of Bottles Sold (thousands)');
      //chart.xAxis().labels().padding(5);

      // create first series with mapped data
       var firstSeries = chart.line(firstSeriesData);
      firstSeries.name('Tumbuh Kembang Anak');
	  firstSeries.stroke("3 red");
      firstSeries.hovered().markers().enabled(true).type('circle').size(8);
      firstSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);
		
		// adjust markers of a series
		  var markers = firstSeries.markers();
		  markers.enabled(true);
		  markers.fill("red");
		  markers.stroke("1 white");
		  var hoverMarkers = firstSeries.hovered().markers();
		  hoverMarkers.fill("darkred");
		  hoverMarkers.stroke("1 white");
		  
		  
	

      // create second series with mapped data
/*     
	 var secondSeries = chart.line(secondSeriesData);
      secondSeries.name('Whiskey');
      secondSeries.hovered().markers().enabled(true).type('circle').size(4);
      secondSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);

      // create third series with mapped data
      var thirdSeries = chart.line(thirdSeriesData);
      thirdSeries.name('Tequila');
      thirdSeries.hovered().markers().enabled(true).type('circle').size(4);
      thirdSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);

	*/
  // turn the legend on
      //chart.legend().enabled(true).fontSize(13).padding([0, 0, 10, 0]);
	  
	  // set chart background
	  chart.background().fill({
		src: "<?php echo base_url(); ?>assets/images/kkaform2.PNG",
		mode: "fit"
	  });
	

      // set container id for the chart
      chart.container('container');
      // initiate chart drawing
      chart.draw();
    });
	<?php
		$data="";
		//$sql="SELECT a.umur kkaid,b.umur FROM tugas_kka a LEFT JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' ) b ON a.umur=b.tugas_id ORDER BY a.umur";
		$sql="SELECT (a.umur) kkaid,MAX(b.tugas_id) tugas_id FROM tugas_kka a LEFT JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' AND status='1' ) b ON a.umur=b.umur WHERE a.umur>36 GROUP BY a.umur  ORDER BY a.umur";
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			if ($rw->tugas_id!='') $data.="['".$rw->kkaid."','".$rw->tugas_id."'],"; else $data.="['".$rw->kkaid."',],";
		}
	?>
    function getData() {
      return [
        <?php echo $data; ?>
      ];
    }
	<?php } ?>
	<?php if ($this->input->get('type')==''){ ?>
    anychart.onDocumentReady(function () {
      // create data set on our data
      var dataSet = anychart.data.set(getData());

      // map data for the first series, take x from the zero column and value from the first column of data set
      var firstSeriesData = dataSet.mapAs({ x: 0, value: 1 });
	  
	 

      // map data for the second series, take x from the zero column and value from the second column of data set
    //  var secondSeriesData = dataSet.mapAs({ x: 0, value: 2 });

      // map data for the third series, take x from the zero column and value from the third column of data set
      //var thirdSeriesData = dataSet.mapAs({ x: 0, value: 3 });

      // create line chart
      var chart = anychart.line();

      // turn on chart animation
      chart.animation(true);
	  
	   // Set width bound
		chart.width('1158');

		// Set height bound
		chart.height('600');

      // set chart padding
      //chart.padding([top, right, bottom, left]);
	  //chart.padding([90, 395, 114, 365]);
	  //chart.padding([72, 295, 94, 282]);
	  //chart.padding([72]);
	  
	  var padding = chart.padding();

		padding.top(72);
		padding.left(322);
		padding.bottom(94);
		padding.right(249);
	  
	  // enable major grids
	  /*
		chart.xGrid().enabled(true);
		chart.yGrid().enabled(true);
		// enable minor grids
		chart.xMinorGrid().enabled(true);
		chart.yMinorGrid().enabled(true);
	*/	
		
      // turn on the crosshair
      chart.crosshair().enabled(true).yLabel(false).yStroke(null);

      // set tooltip mode to point
      chart.tooltip().positionMode('point');
		
	  chart.yScale().maximum(36);
      chart.yAxis().ticks().position("outside");
	  chart.yScale().ticks().allowFractional(false);
	  chart.yScale().minimum(0.0)

	  
	  var xAxis = chart.xAxis();
	  xAxis.enabled(false);
	  var yAxis = chart.yAxis();
	  yAxis.enabled(false);

      // set yAxis title
     // chart.yAxis().title('Number of Bottles Sold (thousands)');
      //chart.xAxis().labels().padding(5);

      // create first series with mapped data
      var firstSeries = chart.line(firstSeriesData);
      firstSeries.name('Tumbuh Kembang Anak');
	  firstSeries.stroke("3 red");
      firstSeries.hovered().markers().enabled(true).type('circle').size(8);
      firstSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);
		
		// adjust markers of a series
		  var markers = firstSeries.markers();
		  markers.enabled(true);
		  markers.fill("red");
		  markers.stroke("1 white");
		  var hoverMarkers = firstSeries.hovered().markers();
		  hoverMarkers.fill("darkred");
		  hoverMarkers.stroke("1 white");
		  
	
		

      // create second series with mapped data
/*     
	 var secondSeries = chart.line(secondSeriesData);
      secondSeries.name('Whiskey');
      secondSeries.hovered().markers().enabled(true).type('circle').size(4);
      secondSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);

      // create third series with mapped data
      var thirdSeries = chart.line(thirdSeriesData);
      thirdSeries.name('Tequila');
      thirdSeries.hovered().markers().enabled(true).type('circle').size(4);
      thirdSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);

	*/
  // turn the legend on
      //chart.legend().enabled(true).fontSize(13).padding([0, 0, 10, 0]);
	  
	  // set chart background
	  chart.background().fill({
		src: "<?php echo base_url(); ?>assets/images/kkaform.PNG",
		mode: "fit"
	  });
	

      // set container id for the chart
      chart.container('container');
      // initiate chart drawing
      chart.draw();
    });
	<?php
		$data="";
		//$sql="SELECT a.umur kkaid,b.umur FROM tugas_kka a LEFT JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' ) b ON a.umur=b.tugas_id ORDER BY a.umur";
		$sql="SELECT (a.umur) kkaid,MAX(b.tugas_id) tugas_id FROM tugas_kka a LEFT JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' AND status='1' ) b ON a.umur=b.umur GROUP BY a.umur  ORDER BY a.umur";
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			if ($rw->tugas_id!='') $data.="['".$rw->kkaid."','".$rw->tugas_id."'],"; else $data.="['".$rw->kkaid."',],";
		}
	?>
    function getData() {
      return [
        <?php echo $data; ?>
      ];
    }
  	<?php } ?>
	
</script>
	<?php } ?>
	<?php if ($action=='detilkka' && $this->input->get('tab')==''){?>
	<script>
	/*
	$('#ckstatus').change(function() {
		console.log('ckstatus');
		if(this.checked) {
			console.log('Ya');
			$('#dvumur').show();
			$("#umur").prop('required',true);
			
		}else{
			$('#dvumur').hide();
			$("#umur").prop('required',false);
		}
		        
	});
	*/
	$('input[type=radio][name=ckstatus]').change(function() {
		if (this.value == '1') {
			$('#dvumur').show();
			$("#umur").prop('required',true);
		}
		else if (this.value == '') {
			$('#dvumur').hide();
			$("#umur").prop('required',false);
		}
	});
	</script>
	<?php } ?>
	<?php if ($action=='detilkka' && $this->input->get('tab')=='profil'){?>
	
	<script>
		$('.datepicker').pickadate({format: 'dd-mm-yyyy',hiddenName: true,selectYears:true,selectMonths:true,});
		$("#ikut").change(function(){
			if ($(this).val()=='Tidak') {
				$('#posyandu').prop('readonly', true);
				$('#posyandu').prop('required', false);
				$('#div1').hide();
				$('#div2').hide();
		} else  {
			$('#posyandu').prop('readonly', false);
			$('#posyandu').prop('required', true);
			$('#div1').show();
			$('#div2').show();
		}
		}); 
		$(".numbers").keydown(function(event){
			if (event.shiftKey == true) {
				event.preventDefault();
			}

			if ((event.keyCode >= 48 && event.keyCode <= 57) || 
				(event.keyCode >= 96 && event.keyCode <= 105) || 
				event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 37 ||
				event.keyCode == 39 || event.keyCode == 46 || event.keyCode == 190 || event.keyCode == 110) {

			} else {
				event.preventDefault();
			}

			if($(this).val().indexOf('.') !== -1 && event.keyCode == 190)
				event.preventDefault(); 
			//if a decimal has been added, disable the "."-button
		})
		$('#regform').validate({
			rules: {
				 nik : {
                    minlength : 16
                },
			},
			messages:{		
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});
	</script>
	<?php } ?>
	<?php if ($action=='tambahkka'){?>
	<script>
		$('.datepicker').pickadate({format: 'dd-mm-yyyy',hiddenName: true,selectYears:true,selectMonths:true,});
		$("#ikut").change(function(){
			if ($(this).val()=='Tidak') {
				$('#posyandu').prop('readonly', true);
				$('#posyandu').prop('required', false);
				$('#div1').hide();
				$('#div2').hide();
		} else  {
			$('#posyandu').prop('readonly', false);
			$('#posyandu').prop('required', true);
			$('#div1').show();
			$('#div2').show();
		}
		}); 
		$(".numbers").keydown(function(event){
			if (event.shiftKey == true) {
				event.preventDefault();
			}

			if ((event.keyCode >= 48 && event.keyCode <= 57) || 
				(event.keyCode >= 96 && event.keyCode <= 105) || 
				event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 37 ||
				event.keyCode == 39 || event.keyCode == 46 || event.keyCode == 190 || event.keyCode == 110) {

			} else {
				event.preventDefault();
			}

			if($(this).val().indexOf('.') !== -1 && event.keyCode == 190)
				event.preventDefault(); 
			//if a decimal has been added, disable the "."-button
		})
		$('#regform').validate({
			rules: {
				 nik : {
                    minlength : 16
                },
			},
			messages:{		
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});
	</script>
	<?php } ?>
	<?php if ($action=='ubahpwd'){?>
	<script>
	$('#regform').validate({
			rules: {
				 pwd : {
                    minlength : 6
                },
                cpwd : {
                    minlength : 6,
                    equalTo : "#pwd"
                }
			},
			messages:{		
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});
	</script>
	<?php } ?>
	<?php if ($action=='profile'){?>
	<script>
		$('.select2').select2({width:'100%',allowClear: true,placeholder: ""});
		$("#isbkb").change(function(){
			if ($(this).val()=='Tidak') {$('#divbkb').hide();} else  {$('#divbkb').show();}
		}); 
		$("#prop").change(function(){
			var prop = $("#prop").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKabupaten",
				data: "prop="+prop,
				cache: false,
				success: function(data){
					$("#kab").html(data);
					//$('#kab').val(null).trigger('change');
					$("#kec").html('');
					$("#kel").html('');
					
				}
			});
		});
		$("#kab").change(function(){
			var prop = $("#prop").val();
			var kab = $("#kab").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKecamatan",
				data: "prop="+prop+"&kab="+kab,
				cache: false,
				success: function(data){
					$("#kec").html(data);
					$("#kel").html('');
					
				}
			});
		});
		$("#kec").change(function(){
			var prop = $("#prop").val();
			var kab = $("#kab").val();
			var kec = $("#kec").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKelurahan",
				data: "prop="+prop+"&kab="+kab+"&kec="+kec,
				cache: false,
				success: function(data){
					$("#kel").html(data);
					
				}
			});
		});
		$( "#bkb").select2({        
						ajax: {
							url: "<?php echo base_url(); ?>user/getBKB",
							dataType: 'json',
							delay: 250,
							data: function (params) {
								return {
									prop:$('#prop').select2('data')[0].text,
									kab:$('#kab').select2('data')[0].text,
									kec:$('#kec').select2('data')[0].text,
									kel:$('#kel').select2('data')[0].text,
									q: params.term // search term
								};
							},
							processResults: function (data) {
								// parse the results into the format expected by Select2.
								// since we are using custom formatting functions we do not need to
								// alter the remote JSON data
								return {
									results: data
								};
							},
							cache: true
						},
						//minimumInputLength: 2,
						width:"100%",
						allowClear: true,
						placeholder: ""
	});
	$('#regform').validate({
			rules: {
				nik : {
                    minlength : 16
                },

			},
			messages:{			
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});	
	</script>
	<?php } ?>
	<?php if ($action=='register'){?>
	<script>
		$('.select2').select2({width:'100%',allowClear: true,placeholder: ""});
		$("#isbkb").change(function(){
			if ($(this).val()=='Tidak') {$('#divbkb').hide();} else  {$('#divbkb').show();}
		}); 
		$("#prop").change(function(){
			var prop = $("#prop").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKabupaten",
				data: "prop="+prop,
				cache: false,
				success: function(data){
					$("#kab").html(data);
					//$('#kab').val(null).trigger('change');
					$("#kec").html('');
					$("#kel").html('');
					
				}
			});
		});
		$("#kab").change(function(){
			var prop = $("#prop").val();
			var kab = $("#kab").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKecamatan",
				data: "prop="+prop+"&kab="+kab,
				cache: false,
				success: function(data){
					$("#kec").html(data);
					$("#kel").html('');
					
				}
			});
		});
		$("#kec").change(function(){
			var prop = $("#prop").val();
			var kab = $("#kab").val();
			var kec = $("#kec").val();
			$.ajax({
				url: "<?php echo base_url(); ?>user/getKelurahan",
				data: "prop="+prop+"&kab="+kab+"&kec="+kec,
				cache: false,
				success: function(data){
					$("#kel").html(data);
					
				}
			});
		});
		$( "#bkb").select2({        
						ajax: {
							url: "<?php echo base_url(); ?>user/getBKB",
							dataType: 'json',
							delay: 250,
							data: function (params) {
								return {
									prop:$('#prop').select2('data')[0].text,
									kab:$('#kab').select2('data')[0].text,
									kec:$('#kec').select2('data')[0].text,
									kel:$('#kel').select2('data')[0].text,
									q: params.term // search term
								};
							},
							processResults: function (data) {
								// parse the results into the format expected by Select2.
								// since we are using custom formatting functions we do not need to
								// alter the remote JSON data
								return {
									results: data
								};
							},
							cache: true
						},
						//minimumInputLength: 2,
						width:"100%",
						allowClear: true,
						placeholder: ""
	});
		$('#regform').validate({
			rules: {
				nik : {
                    minlength : 16
                },
				 pwd : {
                    minlength : 6
                },
                cpwd : {
                    minlength : 6,
                    equalTo : "#pwd"
                },
				hp: {
					required: true,
					minlength : 8,
					number: true,
					remote: {
                        url: "<?php echo base_url(); ?>user/checkHP",
                        type: "post",
                        data: {
                          email: function() {
                            return $( "#hp" ).val();
                          }
                        }
                      } 
				},/*
				email: {
					required: true,
					email: true,
					remote: {
                        url: "<?php echo base_url(); ?>user/checkEmail",
                        type: "post",
                        data: {
                          email: function() {
                            return $( "#email" ).val();
                          }
                        }
                      }     
				}*/

			},
			messages:{/*
				email: {
                    remote: "Email sudah di pakai user lain."
                },*/
				hp: {
                    remote: "No HP sudah di pakai user lain."
                }				
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});
	</script>
	<?php } ?>
	<?php if ($action=='detilppa'){?>
	<script>
		$(".delppa").click(function(e){
			var hid = $(this).data("hid");
			e.preventDefault();
		 	Swal.fire({
                title: 'Yakin akan menghapus ?',
                text: "Data yang dihapus tidak bisa dikembalikan lagi.",
                type: 'warning',
                showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#FF586B',
				confirmButtonText: 'Ya, hapus saja.',
				cancelButtonText: 'Batal',
				confirmButtonClass: 'btn btn-success mr-5',
				cancelButtonClass: 'btn btn-danger',
				buttonsStyling: true,
				reverseButtons:true,
            }).then((result) => {
				if (result.value) {
					$('.preloader').show();
					$.ajax({
						url: "<?php echo base_url(); ?>user/del_pengukuran",
						data: "hid=" + hid,
						cache: false,
						method: 'post',
						success: function(data) {
							//alert(data);
							location.reload();
						}
					})
				}
            })	
		})
	</script>
	<?php } ?>
	<?php if ($action=='tambahppa' || $action=='editppa'){?>
	<script>
		$('.datepicker').pickadate({format: 'dd-mm-yyyy',hiddenName: true,selectYears:true,selectMonths:true,});
		
		$(".numbers").keydown(function(event){
			if (event.shiftKey == true) {
				event.preventDefault();
			}

			if ((event.keyCode >= 48 && event.keyCode <= 57) || 
				(event.keyCode >= 96 && event.keyCode <= 105) || 
				event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 37 ||
				event.keyCode == 39 || event.keyCode == 46 || event.keyCode == 190 || event.keyCode == 110) {

			} else {
				event.preventDefault();
			}

			if($(this).val().indexOf('.') !== -1 && event.keyCode == 190)
				event.preventDefault(); 
			//if a decimal has been added, disable the "."-button
		})		
		
		$('#regform').validate({
			rules: {
				 nik : {
                    minlength : 16
                },
			},
			messages:{		
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});
	</script>
	<?php } ?>
	<?php if ($action=='forgetpwd'){?>
	<script>
		
		
		$('#regform').validate({
			rules:{
				email: {
					required: true,
					email: true, 
				}
			},
			messages:{		
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});
	</script>
	<?php } ?>
	<?php if ($action=='linkreset'){?>
	<script>
		
		
		$('#regform').validate({
			rules:{
				 pwd : {
                    minlength : 6
                },
                cpwd : {
                    minlength : 6,
                    equalTo : "#pwd"
                }
			},
			messages:{		
			},
			highlight: function (input) {
				$(input).parents('.form-line').addClass('alert-danger');
			},
			unhighlight: function (input) {
				$(input).parents('.form-line').removeClass('alert-danger');
			},
			errorPlacement: function (error, element) {
				$(element).parents('.group').append(error);
			}
	});
	</script>
	<?php } ?>
</body>
</html>
