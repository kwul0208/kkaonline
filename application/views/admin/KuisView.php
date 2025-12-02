<div class="row page-titles">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="d-flex no-block align-items-center">
					<div>
						<h4 class="card-title">Master Kuis</h4>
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
								<th scope="col" width="20%">Kategori</th>
								<th scope="col" width="30%">Pertanyaan</th>
								<th scope="col" width="50%">Jawaban</th>		
							</tr>
						</thead>
						<tbody>
						<?php
							$n=0;
							if ($this->input->get('kategori')!='') $sql2=" WHERE a.kategori_id='".$this->input->get('kategori')."'"; else $sql2="";
							$sql="SELECT a.*,b.kategori FROM questions a JOIN categories b ON a.kategori_id=b.hid $sql2";
							
							$pangkat = $this->db->query($sql);
							foreach ($pangkat->result() as $rw){
								
								$n++;
								echo '<tr>';
								echo '<td>';
								echo '<a class="ls-modal" href="'.base_url().'master/modal?action='.$action.'&hid='.$rw->hid.'"><i class="ti-pencil"></i></a>';
								echo '<a href="" class="del" data-id="'.md5($rw->hid).'"><i class="ti-trash"></i></a>';
								echo '</td>';
								echo '<td>'.$rw->kategori.'</td>';
								echo '<td>'.$rw->pertanyaan.'</td>';
								echo '<td>';
								echo '<table class="table table-striped">
													<thead>
														<tr>
														<th>No</th>
														<th>Jawaban</th>
														<th>Nilai</th>	
														<th><a href="'.base_url().'master/modal?action=answer&kategori='.$rw->kategori_id.'&hid='.$rw->hid.'&jhid=" class="btn btn-link ls-modal" title="Tambah"><i class="fa fa-plus-circle"></i></th>										
														</tr>
													</thead>
													<tbody>';
														
															$l=0;		
															$sql="SELECT * FROM answers WHERE question_id='".$rw->hid."'";
															$query2 = $this->db->query($sql);	
															foreach ($query2->result() as $rw2){		
																$l++;
																echo '<tr>';
																echo '<td>'.$l.'</td>';
																echo '<td>'.$rw2->jawaban.'</td>';
																echo '<td>'.$rw2->nilai.'</td>';
																echo '<td>';
																echo '<a href="'.base_url().'master/modal?action=answer&kategori='.$rw->kategori_id.'&hid='.$rw->hid.'&jhid='.$rw2->hid.'" class="btn btn-link ls-modal" title="Update"><i class="ti-pencil"></i></a>';
																echo '<button aria-label="" class="btn btn-link deljwb" data-id="'.$rw2->hid.'"><i class="ti-trash"></i></button>';
																echo '</td>';
																echo '</tr>';
															}
														
												echo '</tbody></table>';
								echo '</td>';								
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
						url: "<?php echo base_url(); ?>master/del_<?php echo $action; ?>",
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
	$("#datatable").on("click", ".deljwb", function(e){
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
						url: "<?php echo base_url(); ?>master/del_jwb",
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