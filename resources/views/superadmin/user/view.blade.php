@extends('layouts.superadmin')

@section('content')
            <div class="container-fluid pt-25">
            @csrf
            @php
            $messagewarning = Session::get('warning');
            $messagesuccess = Session::get('success');
            @endphp
            @if (Session::get('success'))
                <div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					<i class="zmdi zmdi-check pr-15 pull-left"></i><p class="pull-left">Berhasil ! {{ $messagesuccess }}</p>
					<div class="clearfix"></div>
				</div>
            @endif
            @if (Session::get('warning'))
                <div class="alert alert-danger alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
					<i class="zmdi zmdi-block pr-15 pull-left"></i><p class="pull-left">Gagal ! {{ $messagewarning }}</p>
					<div class="clearfix"></div>
				</div>
            @endif
                <!-- Title -->
				<div class="row heading-bg">
					<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
					  <h5 class="txt-dark">Data User</h5>
					</div>
					<!-- Breadcrumb -->
					<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
					  <ol class="breadcrumb">
						<li><a href="index.html">Home</a></li>
						<li class="active"><span>User</span></li>
					  </ol>
					</div>
					<!-- /Breadcrumb -->
				</div>
				<!-- /Title -->

				<!-- Row -->
				<div class="row">
					<div class="col-sm-12">
						<div class="panel panel-default card-view">
							<div class="panel-heading">
								<div class="pull-left">
                                    <button class="btn btn-primary btn-lable-wrap left-label btn-sm" data-toggle="modal" data-target="#responsive-modal"> <span class="btn-label"><i class="fa fa-plus"></i> </span><span class="btn-text">Tambah</span></button>
                                    <!-- /.modal tambah -->
									<div id="responsive-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
										<div class="modal-dialog">
											<div class="modal-content">
												<div class="modal-header">
													<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
													<h5 class="modal-title">Tambah Data User</h5>
												</div>
												<div class="modal-body">
													<form action="/superadmin/user/store" method="POST">
                                                    @csrf
														<div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Username :</label>
															<input type="text" class="form-control" name="username">
														</div>
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Nama Lengkap :</label>
															<input type="text" class="form-control" name="nama">
														</div>
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">NIP :</label>
															<input type="text" class="form-control" name="nip">
														</div>
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Tanggal Lahir :</label>
															<input type="date" class="form-control" name="tgl_lahir">
														</div>
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Jabatan :</label>
															<input type="text" class="form-control" name="jabatan">
														</div>
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Status :</label>
		                                                    <select class="form-control" name="role">
		                                                    	<option value="1">Admin</option>
		                                                    	<option value="2">User</option>
		                                                    </select>
														</div>
												</div>
												<div class="modal-footer">
                                                    <button type="submit" class="btn btn-success">Simpan</button>
													<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
												</div>
                                                </form>
											</div>
										</div>
									</div>
                                    <!-- /.modal -->
                                    <!-- /.modal edit -->
									<div id="editdata" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
										<div class="modal-dialog">
                                            <form action="/superadmin/user/update" method="POST" id="formStore">
                                            @csrf
											<div class="modal-content">
												<div class="modal-header">
													<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
													<h5 class="modal-title">Edit Data User</h5>
												</div>
												<div class="modal-body" id="loadedit">
                                                        <!-- /. isi modal edit -->
												</div>
												<div class="modal-footer">
                                                    <button type="submit" class="btn btn-success">Simpan</button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
												</div>
                                                </form>
											</div>
										</div>
									</div>
                                    <!-- /.modal -->
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="table-wrap">
										<div class="table-responsive">
											<table id="datable_1" class="table table-hover table-bordered display mb-30" >
												<thead>
													<tr>
														<th style="text-align:center;">No.</th>
														<th style="text-align:center;">Username</th>
                                                        <th style="text-align:center;">Nama Lengkap</th>
                                                        <th style="text-align:center;">NIP</th>
                                                        <th style="text-align:center;">Tanggal Lahir</th>
                                                        <th style="text-align:center;">Jabatan</th>
                                                        <th style="text-align:center;">Role</th>
														<th style="text-align:center;">Status</th>
														<th style="text-align:center;">Aksi</th>
													</tr>
												</thead>
												<tfoot>
													<tr>
														<th style="text-align:center;">No.</th>
														<th style="text-align:center;">Username</th>
                                                        <th style="text-align:center;">Nama Lengkap</th>
                                                        <th style="text-align:center;">NIP</th>
                                                        <th style="text-align:center;">Tanggal Lahir</th>
                                                        <th style="text-align:center;">Jabatan</th>
                                                        <th style="text-align:center;">Role</th>
														<th style="text-align:center;">Status</th>
														<th style="text-align:center;" width="10px">Aksi</th>
													</tr>
												</tfoot>
												<tbody>
                                                     @foreach ($user as $d)
													<tr>
														<td style="text-align:center;">{{ $loop->iteration }}</td>
								                        <td>{{ $d->username}}</td>
                                                        <td>{{ $d->nama}}</td>
                                                        <td style="text-align:center;">{{ $d->nip}}</td>
                                                        <td style="text-align:center;">{{ date('d-m-Y', strtotime($d->tgl_lahir)) }}</td>
                                                        <td>{{ $d->jabatan}}</td>
                                                        @if ($d->role == 1)
								                        <td style="text-align:center;">Admin</td>
                                                        @else
                                                        <td style="text-align:center;">User</td>
                                                        @endif
														@if ($d->status == 1)
								                        <td style="text-align:center;"><span class="label label-success">AKTIF</span></td>
                                                        @else
                                                        <td style="text-align:center;"><span class="label label-warning">NONAKTIF</span></td>
                                                        @endif
														<td style="text-align: center;">
                                                            <div style="display: flex; gap: 10px; justify-content: center;">
                                                                <a type="button" href="#" data-id="{{ Crypt::encrypt($d->id_user) }}" data-toggle="modal" class="btn btn-primary btn-icon-anim btn-circle edit" style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;" title="Edit Data"><i class="fa fa-pencil"></i></a>
                                                                <a data-id="{{ Crypt::encrypt($d->id_user) }}" class="btn btn-warning btn-icon-anim btn-circle reset" style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;" title="Reset Password"><i class="fa fa-refresh"></i></a>
                                                                <a data-id="{{ Crypt::encrypt($d->id_user) }}" class="btn btn-danger btn-icon-anim btn-circle hapus" style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;" title="Hapus Data"><i class="fa fa-trash"></i></a>
                                                            </div>
                                                        </td>
													</tr>
                                                    @endforeach
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /Row -->
			</div>
@endsection

@push('myscript')

<!-- Button Edit -->
<script>
$('.edit').click(function(){
    var id_user = $(this).attr('data-id');
    $.ajax({
             type: 'POST',
             url: '/superadmin/user/edit',
             cache: false,
             data: {
                 _token: "{{ csrf_token() }}",
                 id_user: id_user
             },
             success: function(respond) {
                 $("#loadedit").html(respond);
             }
         });
     $("#editdata").modal("show");

});
var span = document.getElementsByClassName("close")[0];
</script>
<!-- END Button Edit -->

 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Button Hapus -->
<script>
$('.hapus').click(function(){
    var id_user = $(this).attr('data-id');
Swal.fire({
  title: "Apakah Anda Yakin Data Ini Ingin Di Hapus ?",
  text: "Jika Ya Maka Data Akan Terhapus Permanen",
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
  confirmButtonText: "Ya, Hapus Saja!"
}).then((result) => {
  if (result.isConfirmed) {
    window.location = "/superadmin/seksi/"+id_user+"/hapus"

  }
});
});
</script>
<!-- END Button Hapus -->

@endpush
