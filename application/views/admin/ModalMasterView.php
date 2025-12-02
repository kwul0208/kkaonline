
<?php if ($action=='admin'){
	$query = $this->db->get_where('admin',array('hid' => $hid));
	$rw=$query->row_array();
	
?>
<form method="post" class="form-material" name="formmst" id="formmst" action="<?php echo base_url(); ?>master/add_users">
<input type="hidden" name="hid" value="<?php echo $hid; ?>"/>
<div class="modal-header alert-info">
	<h4 class="modal-title" id="myLargeModalLabel">Master Admin</h4>
	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
</div>
<div class="modal-body">
	<div class="row">
		
		<div class="col-md-4">
			<div class="form-group">
				<label>Username</label>
				<input type="text" name="uname" class="form-control" value="<?php if (!empty($rw)) echo $rw['username']; ?>" <?php if ($hid!='') echo 'readonly'; ?> required> 
			</div>
		</div>
		<div class="col-md-8">
			<div class="form-group">
				<label>Nama Lengkap</label>
				<input type="text" name="fname" class="form-control" value="<?php if (!empty($rw)) echo $rw['fullname']; ?>" required> 
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label>Password<?php if ($hid!='') echo '<small>Isi jika ingin merubah password.</small>'; ?></label>
				<input type="password" name="ppwd" id="ppwd" class="form-control" value="" <?php if ($hid=='') echo 'required'; ?>> 
			</div>
		</div>	
		<div class="col-md-6">
			<div class="form-group">
				<label>Confirm Password</label>
				<input type="password" name="cpwd" id="cpwd" class="form-control" value="" <?php if ($hid=='') echo 'required'; ?>> 
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				<label>Roles</label>
				<?php
					if (!empty($rw)) $status=$rw['auth']; else $status="";
					$list=array('Super Administrator','Admin Provinsi');
					$list2=array('1','2');
					echo $this->ReferensiModel->LoadList($list,$list,'roles',$status,'class="form-control custom-select" required','');
				?>
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				<label>Province</label>
				<?php
					if (!empty($rw)) $status=$rw['province_id']; else $status="";
					$sql="SELECT id kode,name nilai FROM province";
					echo $this->ReferensiModel->LoadListMaster($sql,'province',$status,'class="form-control custom-select"','');
				?>
			</div>
		</div>
	</div>
</div>
<div class="modal-footer">
	<button type="button" class="btn btn-sm btn-danger waves-effect text-left" data-dismiss="modal">Tutup</button>
	<button type="submit" class="btn btn-sm btn-primary waves-effect text-left">Simpan</button>
</div>
</form>
<script>
$(document).ready(function(){	
	$('#formmst').validate({
			rules: {
				 ppwd : {
                    minlength : 6
                },
                cpwd : {
                    minlength : 6,
                    equalTo : "#ppwd"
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
				$(element).parents('.form-group').append(error);
			}
	});
})
</script>
<?php } ?>
<?php if ($action=='users'){
	$query = $this->db->get_where('users',array('id' => $hid));
	$rw=$query->row_array();
	
?>
<form method="post" class="form-material" name="formmst" id="formmst" action="<?php echo base_url(); ?>master/update_users">
<input type="hidden" name="hid" value="<?php echo $hid; ?>"/>
<div class="modal-header alert-info">
	<h4 class="modal-title" id="myLargeModalLabel">Reset Password</h4>
	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
</div>
<div class="modal-body">
	<div class="row">
		
		
		<div class="col-md-12">
			<div class="form-group">
				<label>Nama Lengkap</label>
				<input type="text" name="fname" readonly class="form-control" value="<?php if (!empty($rw)) echo $rw['name']; ?>" required> 
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label>Email</label>
				<input type="text" name="email" class="form-control" value="<?php if (!empty($rw)) echo $rw['email']; ?>"> 
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label>No HP</label>
				<input type="text" name="nohp" class="form-control" value="<?php if (!empty($rw)) echo $rw['nohp']; ?>"> 
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label>Password<?php if ($hid!='') echo '<small>Isi jika ingin merubah password.</small>'; ?></label>
				<input type="password" name="ppwd" id="ppwd" class="form-control" value=""> 
			</div>
		</div>	
		<div class="col-md-6">
			<div class="form-group">
				<label>Confirm Password</label>
				<input type="password" name="cpwd" id="cpwd" class="form-control" value=""> 
			</div>
		</div>
	</div>
</div>
<div class="modal-footer">
	<button type="button" class="btn btn-sm btn-danger waves-effect text-left" data-dismiss="modal">Tutup</button>
	<button type="submit" class="btn btn-sm btn-primary waves-effect text-left">Simpan</button>
</div>
</form>
<script>
$(document).ready(function(){	
	$('#formmst').validate({
			rules: {
				 ppwd : {
                    minlength : 6
                },
                cpwd : {
                    minlength : 6,
                    equalTo : "#ppwd"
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
				$(element).parents('.form-group').append(error);
			}
	});
})
</script>
<?php } ?>
<?php if ($action=='tugasp'){
	$query = $this->db->get_where('tugas_kka',array('hid' => $hid));
	$rw=$query->row_array();
	
?>
<form method="post" class="form-material" name="formmst" id="formmst" action="<?php echo base_url(); ?>master/update_tugasp">
<input type="hidden" name="hid" value="<?php echo $hid; ?>"/>
<div class="modal-header alert-info">
	<h4 class="modal-title" id="myLargeModalLabel">Reset Password</h4>
	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
</div>
<div class="modal-body">
	<div class="row">
		
		
		<div class="col-md-12">
			<div class="form-group">
				<label>Tugas</label>
				<input type="text" name="tugas" class="form-control" value="<?php if (!empty($rw)) echo $rw['tugas']; ?>" required> 
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				<label>Pesan</label>
				<input type="text" name="pesan" class="form-control" value="<?php if (!empty($rw)) echo $rw['pesan']; ?>" required> 
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label>Umur (bulan)</label>
				<input type="text" name="umur" class="form-control" value="<?php if (!empty($rw)) echo $rw['umur']; ?>" required> 
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label>Kode</label>
				<input type="text" name="kode" class="form-control" value="<?php if (!empty($rw)) echo $rw['kode']; ?>" required> 
			</div>
		</div>
	</div>
</div>
<div class="modal-footer">
	<button type="button" class="btn btn-sm btn-danger waves-effect text-left" data-dismiss="modal">Tutup</button>
	<button type="submit" class="btn btn-sm btn-primary waves-effect text-left">Simpan</button>
</div>
</form>
<script>
$(document).ready(function(){	
	$('#formmst').validate({
			rules: {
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
				$(element).parents('.form-group').append(error);
			}
	});
})
</script>
<?php } ?>