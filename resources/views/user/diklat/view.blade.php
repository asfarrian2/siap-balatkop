@extends('layouts.user')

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
					  <h5 class="txt-dark">Data Agenda Diklat</h5>
					</div>
					<!-- Breadcrumb -->
					<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
					  <ol class="breadcrumb">
						<li><a href="index.html">Home</a></li>
						<li class="active"><span>Agenda Diklat</span></li>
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
													<h5 class="modal-title">Tambah Data Agenda Diklat</h5>
												</div>
												<div class="modal-body">
													<form action="/diklat/store" method="POST">
                                                    @csrf
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Judul Diklat :</label>
															<input type="text" class="form-control" name="nama">
														</div>
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Tanggal Mulai :</label>
															<input type="date" class="form-control" name="tgl_mulai" id="tgl_mulai">
														</div>
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Tanggal Akhir :</label>
															<input type="date" class="form-control" name="tgl_akhir" id="tgl_akhir">
														</div>
                                                        <div class="form-group">
															<label for="recipient-name" class="control-label mb-10">Penyelenggara / Seksi :</label>
		                                                    <select class="form-control" name="id_seksi" required>
                                                                <option value="">- Pilih Penyelenggara -</option>
                                                                 @foreach ($seksi as $d)
                                                                <option value="{{ $d->id_seksi }}">{{ $d->seksi }}</option>
                                                                @endforeach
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
                                            <form action="/diklat/update" method="POST" id="formStore">
                                            @csrf
											<div class="modal-content">
												<div class="modal-header">
													<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
													<h5 class="modal-title">Edit Data Agenda Diklat</h5>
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
														<th style="text-align:center;">Nama / Judul Diklat</th>
                                                        <th style="text-align:center;">Tanggal</th>
                                                        <th style="text-align:center;">Seksi / Bidang Penyelenggara</th>
														<th style="text-align:center;">Status</th>
														<th style="text-align:center;">Aksi</th>
													</tr>
												</thead>
												<tfoot>
													<tr>
														<th style="text-align:center;">No.</th>
														<th style="text-align:center;">Nama / Judul Diklat</th>
                                                        <th style="text-align:center;">Tanggal</th>
                                                        <th style="text-align:center;">Seksi / Bidang Penyelenggara</th>
														<th style="text-align:center;">Status</th>
														<th style="text-align:center;">Aksi</th>
													</tr>
												</tfoot>
												<tbody>
                                                     @foreach ($diklat as $d)
													<tr>
														<td style="text-align:center;">{{ $loop->iteration }}</td>
                                                        <td>{{ $d->nama}}</td>
                                                        <td style="text-align:center;">{{ date('d-m-Y', strtotime($d->tgl_mulai)) }} - {{ date('d-m-Y', strtotime($d->tgl_akhir)) }}</td>
                                                        <td>{{ $d->seksi}}</td>
														@if ($d->status == 3)
								                        <td style="text-align:center;"><span class="label label-success">Selesai</span></td>
                                                        @elseif($d->status == 2)
								                        <td style="text-align:center;"><span class="label label-primary">Sedang Berlangsung</span></td>
                                                        @elseif($d->status == 1)
								                        <td style="text-align:center;"><span class="label label-danger">Batal</span></td>
                                                        @else
                                                        <td style="text-align:center;"><span class="label label-default">Terjadwal</span></td>
                                                        @endif
														<td style="text-align: center;">
                                                            <div style="display: flex; gap: 10px; justify-content: center;">
                                                                <a type="button" href="#" data-id="{{ Crypt::encrypt($d->id_diklat) }}" data-toggle="modal" class="btn btn-primary btn-icon-anim btn-circle edit" style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;" title="Edit Data"><i class="fa fa-pencil"></i></a>
                                                                <a data-id="{{ Crypt::encrypt($d->id_diklat) }}" class="btn btn-danger btn-icon-anim btn-circle hapus" style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center;" title="Hapus Data"><i class="fa fa-trash"></i></a>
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
        var id_diklat = $(this).attr('data-id');
        $.ajax({
            type: 'POST',
            url: '/diklat/edit',
            cache: false,
            data: {
                _token: "{{ csrf_token() }}",
                id_diklat: id_diklat
            },
            success: function(respond) {
                $("#loadedit").html(respond);
                setTimeout(function(){
                    const tglMulai = document.getElementById('tgl_m');
                    const tglAkhir = document.getElementById('tgl_a');

                    tglMulai.addEventListener('change', () => {
                        const tanggalMulai = new Date(tglMulai.value);
                        const tanggalAkhir = new Date(tglAkhir.value);

                        if (tanggalMulai > tanggalAkhir) {
                            tglAkhir.value = '';
                        }

                        tglAkhir.min = tglMulai.value;
                    });

                    tglAkhir.min = tglMulai.value;
                }, 100);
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
    var id_diklat = $(this).attr('data-id');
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
    window.location = "/diklat/"+id_diklat+"/hapus"

  }
});
});
</script>
<!-- END Button Hapus -->

<script>
    $(document).ready(function() {
        $('#tgl_mulai').on('change', function() {
            const tanggalMulai = $(this).val();
            $('#tgl_akhir').attr('min', tanggalMulai);
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#tgl_m').on('change', function() {
            const tanggalMulai = $(this).val();
            $('#tgl_a').attr('min', tanggalMulai);
        });

        // Tambahkan kode ini untuk mengatur nilai minimum tanggal akhir saat halaman dimuat
        const tanggalMulai = $('#tgl_m').val();
        $('#tgl_a').attr('min', tanggalMulai);
    });
</script>

@endpush
