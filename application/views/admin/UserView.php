<div class="row page-titles">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="d-flex no-block align-items-center">
					<div>
						<h4 class="card-title">User KKA Online</h4>
						<h6 class="card-subtitle">&nbsp;</h6>
					</div>
				</div>
				<form id="form1" role="form" class="form-material" method="get" action="<?php echo base_url() ?>master/users">
				<div class="row">
				<div class="col-md-6">
						<div class="form-group">
							<label>Provinsi</label>
							<?php
								$sql="SELECT id kode,name nilai FROM province";
								echo $this->ReferensiModel->LoadListMaster($sql,'prop',$this->input->get('prop'),'class="form-control select2" onchange="this.form.submit()"');
							?>
						</div>
					</div>	
				</div>	
				</form>
				<div class="table-responsive">
					<table class="table table-striped" id="datatable">
						<thead>
							<tr>
								<th scope="col" width="10%">Action</th>
								<th scope="col">Email</th>
								<th scope="col">Nama Lengkap</th>	
								<th scope="col">No HP</th>
								<th scope="col">Provinsi</th>
								<th scope="col">Tgl Register</th>	
								<th scope="col">Login Terakhir</th>
								<th scope="col">Id</th>						
							</tr>
						</thead>
						<tbody>
						<?php
							//var_dump($_SESSION);
							/*
							$n=0;

							$sql="SELECT a.*,b.name provinsi FROM users a JOIN province b ON a.province_id=b.id";
							$pangkat = $this->db->query($sql);
							foreach ($pangkat->result() as $rw){
								
								$n++;
								echo '<tr>';
								echo '<td>';
								echo '<a class="ls-modal" href="'.base_url().'master/modal?action='.$action.'&hid='.$rw->id.'"><i class="ti-pencil"></i></a>';
								echo '<a href="" class="del" data-id="'.md5($rw->id).'"><i class="ti-trash"></i></a>';
								echo '</td>';
								echo '<td>'.$rw->email.'</td>';
								echo '<td>'.$rw->name.'</td>';
								echo '<td>'.$rw->nohp.'</td>';
								echo '<td>'.$rw->provinsi.'</td>';								
								echo '</tr>';

							}

							*/	
						?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
$(function () {
	var table = $('#datatable').DataTable({ 

        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.

        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo base_url(); ?>master/users_list?prop=<?php echo $this->input->get('prop');?>&",
            "type": "GET"
        },

        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [ 0 ], //first column / numbering column
            "orderable": false, //set not orderable
			"data":null,
			"defaultContent":'<a class="ls-modal" id="btnedit" href="<?php echo base_url() ?>master/modal?action=<?php echo $action; ?>" title="Reset Password"><i class="ti-pencil"></i></a> <a href="" id="btndel"><i class="ti-trash"></i></a>'
        },
		
        ],
		"pageLength": 50

    });
	
	$('#datatable tbody').on('click', '[id*=btnedit]', function (e) {
        var data = table.row($(this).parents('tr')).data();
        var hid = data[0];
       // alert("Hid : " + hid);
        e.preventDefault();       
        $('#largeModal').modal('show').find('.modal-body').load('<?php echo base_url() ?>master/modal?action=<?php echo $action; ?>&hid='+escape(hid));
        $('#modalContent-lg').modal('show').find('.modal-content').html('<div class="spinner-border text-info m-t-10 m-b-10 m-l-10" role="status"><span class="sr-only">Loading...</span></div>').load('<?php echo base_url() ?>master/modal?action=<?php echo $action; ?>&hid='+escape(hid));
		return false;
    });
	$('#datatable tbody').on('click', '[id*=btndel]', function (e) {
		var data = table.row($(this).parents('tr')).data();
        var hid = data[0];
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
						url: "<?php echo base_url(); ?>master/del_users",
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
    });
	
	$('#datatable_length select').addClass('custom-select');
	//$('.select2').select2();
	$('#btntambah').on('click', function(e) {
		$('#modalContent-lg').modal('show').find('.modal-content').html('<div class="spinner-border text-info m-t-10 m-b-10 m-l-10" role="status"><span class="sr-only">Loading...</span></div>').load('<?php echo base_url(); ?>master/modal?action=<?php echo $action; ?>&hid=');
	})
	$("#datatable").on("click", ".ls-modal", function(e){
		e.preventDefault();
		 $('#modalContent-lg').modal('show').find('.modal-content').html('<div class="spinner-border text-info m-t-10 m-b-10 m-l-10" role="status"><span class="sr-only">Loading...</span></div>').load($(this).attr('href'));
	});
	/*
	$("#datatable").on("click", ".del", function(e){
		var hid = $(this).data("id");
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
				$('.preloader').show();
                $.ajax({
					url: "<?php echo base_url(); ?>master/del_users",
					data: "hid=" + hid,
					cache: false,
					method: 'post',
					success: function(data) {
						//alert(data);
						location.reload();
					}
				})
            })	
	})
	*/
})
</script>