<div class="row page-titles">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="d-flex no-block align-items-center">
					<div>
						<h4 class="card-title">Tabel KKA</h4>
						<h6 class="card-subtitle">&nbsp;</h6>
					</div>
					<div class="ml-auto">
						<button type="button" id="btntambah" class="btn btn-sm btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i> Tambah</button>
					</div>
				</div>

				<div class="table-responsive">
					<table class="table table-striped" id="datatable">
						<thead>
							<tr>
								<th scope="col" width="10%">Action</th>
								<th scope="col">Umur</th>
								<th scope="col">Tugas</th>	
								<th scope="col">Pesan</th>
								<th scope="col">Kode</th>								
							</tr>
						</thead>
						<tbody>
						<?php
							$n=0;

							$sql="SELECT * FROM tugas_kka ORDER BY umur";
							$pangkat = $this->db->query($sql);
							foreach ($pangkat->result() as $rw){
								
								$n++;
								echo '<tr>';
								echo '<td>';
								echo '<a class="ls-modal" href="'.base_url().'master/modal?action='.$action.'&hid='.$rw->hid.'"><i class="ti-pencil"></i></a>';
								echo '<a href="" class="del" data-id="'.md5($rw->hid).'"><i class="ti-trash"></i></a>';
								echo '</td>';
								echo '<td>'.$rw->umur.'</td>';
								echo '<td>'.$rw->tugas.'</td>';
								echo '<td>'.$rw->pesan.'</td>';
								echo '<td>'.$rw->kode.'</td>';								
								echo '</tr>';

							}

								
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
	$('#datatable').DataTable({"pageLength": 50});
	$('#datatable_length select').addClass('custom-select');
	//$('.select2').select2();
	$('#btntambah').on('click', function(e) {
		$('#modalContent-lg').modal('show').find('.modal-content').html('<div class="spinner-border text-info m-t-10 m-b-10 m-l-10" role="status"><span class="sr-only">Loading...</span></div>').load('<?php echo base_url(); ?>master/modal?action=<?php echo $action; ?>&hid=');
	})
	$("#datatable").on("click", ".ls-modal", function(e){
		e.preventDefault();
		 $('#modalContent-lg').modal('show').find('.modal-content').html('<div class="spinner-border text-info m-t-10 m-b-10 m-l-10" role="status"><span class="sr-only">Loading...</span></div>').load($(this).attr('href'));
	});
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
				if (result.value) {
					$('.preloader').show();
					$.ajax({
						url: "<?php echo base_url(); ?>master/del_tugasp",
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
})
</script>