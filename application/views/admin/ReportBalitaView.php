<div class="row page-titles">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="d-flex no-block align-items-center">
					<div>
						<h4 class="card-title">Report Pengukuran Balita</h4>
						<h6 class="card-subtitle">&nbsp;</h6>
					</div>
					
				</div>
				<form id="form1" role="form" class="form-material" method="post" action="<?php echo base_url() ?>admin/xlsrptbalita" target="_blank">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Provinsi</label>
							<?php
								$sql="SELECT id kode,name nilai FROM province";
								echo $this->ReferensiModel->LoadListMaster($sql,'prop','','class="form-control select2"');
							?>
						</div>
					</div>	
					<div class="col-md-6 group">
							<label>Kabupaten/Kota</label>
							<select name="kab" id="kab" class="form-control  select2"></select> 
					</div>	
					<div class="col-md-6 group">
							<label>Kecamatan</label>
							<select name="kec" id="kec" class="form-control select2"></select> 
						</div>
					<div class="col-md-6 group">
							<label>Kelurahan</label>
							<select name="kel" id="kel" class="form-control select2"></select>
					</div>
					<div class="col-md-3 group">
							<label>Nama</label>
							<input type="text" class="form-control" id="nama" name="nama">
					</div>
					<div class="col-md-3 group">
							<label>NIK</label>
							<input type="text" class="form-control" id="nik" name="nik">
					</div>
					<div class="col-md-3 group">
							<label>Periode Awal</label>
							<input type="text" class="form-control datepicker" id="tgl1" name="tgl1" value="01-<?php echo date("m-Y"); ?>">
					</div>
					<div class="col-md-3 group">
							<label>Periode Akhir</label>
							<input type="text" class="form-control datepicker" id="tgl2" name="tgl2" value="<?php echo date("d-m-Y"); ?>">
					</div>					
				</div>	
				<div class="row">	
					<div class="col-md-12 group"><br>				
					<button class="btn btn-primary" type="button" id="tampil">Tampilkan</button>
					<button class="btn btn-info" type="button" id="xls">Download</button>
					</div>
				</div>	
				</form>
				<div class="table-responsive mt-lg-4" id="output">
					
				</div>
			</div>
		</div>
	</div>
</div>
<script>
$(function () {
	$('.datepicker').bootstrapMaterialDatePicker({ format: 'DD-MM-YYYY',weekStart: 0, time: false });
	$('#xls').on('click', function(e){
		$('#form1').submit();
	})
	$('#tampil').on('click', function(e){
		var myform = $('#form1');
		var disabled = myform.find(':input:disabled').removeAttr('disabled');		
		var str = $("#form1").serialize();
		disabled.attr('disabled','disabled');
		
		$('.preloader').show();
		$.ajax({
			url: "<?php echo base_url(); ?>admin/tampilrptbalita",
			data: "&"+str,
			cache: false,
			type:'post',
			success: function(data){
				$('#output').html(data);
				$('.preloader').hide();
			}
		});
	})
	$('.select2').select2({width:'100%',allowClear: true,placeholder: ""});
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
})
</script>