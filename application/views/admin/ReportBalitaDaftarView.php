<div class="row page-titles">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="d-flex no-block align-items-center">
					<div>
						<h4 class="card-title">Daftar Balita berdasarkan status gizi</h4>
						<h6 class="card-subtitle">&nbsp;</h6>
					</div>
					
				</div>
				<form id="form1" role="form" class="form-material" method="post" action="<?php echo base_url() ?>admin/xlsrptbalitadaftar" target="_blank">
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
					<div class="col-md-6 group mt-3">
							<label>Status Gizi</label>
							<select name="jenis" id="jenis" class="form-control select2">
								<option value="Tinggi">TB/U > Tinggi</option>
								<option value="Tinggi Normal">TB/U > Normal</option>
								<option value="Pendek">TB/U > Pendek</option>
								<option value="Sangat Pendek">TB/U > Sangat Pendek</option>
								<option value="Lebih">BB/U > Lebih</option>
								<option value="Berat Normal">BB/U > Berat Normal</option>
								<option value="Kurang">BB/U > Kurang</option>
								<option value="Sangat Kurang">BB/U > Sangat Kurang</option>
								<option value="Gizi Buruk">BB/TB > Gizi Buruk</option>
								<option value="Gizi Kurang">BB/TB > Gizi Kurang</option>
								<option value="Gizi Baik">BB/TB > Gizi Baik</option>
								<option value="Risiko Gizi Lebih">BB/TB > Risiko Gizi Lebih</option>
								<option value="Gizi Lebih">BB/TB > Gizi Lebih</option>
								<option value="Obesitas">BB/TB > Obesitas</option>
							</select>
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
			url: "<?php echo base_url(); ?>admin/tampilrptbalitadaftar",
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