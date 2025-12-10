@extends('layouts.user')

@section('content')
            <div class="container-fluid pt-25">

				<!-- Row -->
				<div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="panel panel-default card-view">
							<div class="panel-wrapper collapse in">
								<div class="panel-body text-center">
                                    <img src="/dist/img/Selamat Datang.jpg" class="img-responsive center-block">
                                </div>
							</div>
						</div>
					</div>
				<!-- Row -->

                <!-- Row -->
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
					<div class="panel panel-default card-view">
						<div class="panel-heading">
							<div class="pull-left">
								<h6 class="panel-title txt-dark">JADWAL DIKLAT BULAN INI</h6>
							</div>
							<div class="clearfix"></div>
						</div>
						<div class="panel-wrapper collapse in">
							<div class="panel-body">
									<div class="table-responsive">
										<table class="table table-striped table-bordered mb-0">
											<thead>
												<tr>
													<th width="30px" style="text-align: center"><span class="txt-dark weight-500">NO</span></th>
													<th style="text-align: center" colspan="2"><span class="txt-dark weight-500">NAMA DIKLAT</span></th>
													<th width="210px" style="text-align: center"><span class="txt-dark weight-500">TANGGAL</span></th>
													<th width="90px" style="text-align: center"><span class="txt-dark weight-500">STATUS</span></th>
												</tr>
											</thead>
											<tbody>
                                                @php
                                                    $dataBulanIni = $bulanini->where('tgl_mulai', '>=', now()->startOfMonth())->where('tgl_mulai', '<=', now()->endOfMonth());
                                                @endphp
												 @if($dataBulanIni->count() > 0)
                                                 @foreach ($dataBulanIni as $d)
												<tr>
													<td style="text-align:center;">{{ $loop->iteration }}</td>
                                                    @if ($d->id_seksi == 'S-01')
                                                    <td><img src="/dist/img/koperasi.png" class="img-responsive center-block" style="height: 30px; width: auto;"></td>
                                                    @else
                                                    <td><img src="/dist/img/umkm.png" class="img-responsive center-block" style="height: 30px; width: auto;"></td>
                                                    @endif
                                                    <td>{{ $d->nama}}</td>
                                                    <td style="text-align:center;">{{ date('d-m-Y', strtotime($d->tgl_mulai)) }} - {{ date('d-m-Y', strtotime($d->tgl_akhir)) }}</td>
													@if ($d->status == 3)
							                        <td style="text-align:center;"><span class="label label-success">Selesai</span></td>
                                                    @elseif($d->status == 2)
							                        <td style="text-align:center;"><span class="label label-primary">Sedang Dilaksanakan</span></td>
                                                    @elseif($d->status == 1)
							                        <td style="text-align:center;"><span class="label label-danger">Batal</span></td>
                                                    @else
                                                    <td style="text-align:center;"><span class="label label-default">Terjadwal</span></td>
                                                    @endif
												</tr>
                                                @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="5" style="text-align:center;">Tidak Ada Kegiatan Pelatihan</td>
                                                    </tr>
                                                @endif
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
				    </div>
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
					<div class="panel panel-default card-view">
						<div class="panel-heading">
							<div class="pull-left">
								<h6 class="panel-title txt-dark">JADWAL DIKLAT AKAN DATANG</h6>
							</div>
							<div class="clearfix"></div>
						</div>
						<div class="panel-wrapper collapse in">
							<div class="panel-body">
									<div class="table-responsive">
										<table class="table table-striped table-bordered mb-0">
											<thead>
												<tr>
													<th width="30px" style="text-align: center"><span class="txt-dark weight-500">NO</span></th>
													<th style="text-align: center" colspan="2"><span class="txt-dark weight-500">NAMA DIKLAT</span></th>
													<th width="210px" style="text-align: center"><span class="txt-dark weight-500">TANGGAL</span></th>
													<th width="90px" style="text-align: center"><span class="txt-dark weight-500">STATUS</span></th>
												</tr>
											</thead>
											<tbody>
                                                @if($bulan2->count() > 0)
                                                @foreach ($bulan2 as $d)
												<tr>
													<td style="text-align:center;">{{ $loop->iteration }}</td>
                                                    @if ($d->id_seksi == 'S-01')
                                                    <td><img src="/dist/img/koperasi.png" class="img-responsive center-block" style="height: 30px; width: auto;"></td>
                                                    @else
                                                    <td><img src="/dist/img/umkm.png" class="img-responsive center-block" style="height: 30px; width: auto;"></td>
                                                    @endif
                                                    <td>{{ $d->nama}}</td>
                                                    <td style="text-align:center;">{{ date('d-m-Y', strtotime($d->tgl_mulai)) }} - {{ date('d-m-Y', strtotime($d->tgl_akhir)) }}</td>
													@if ($d->status == 3)
							                        <td style="text-align:center;"><span class="label label-success">Selesai</span></td>
                                                    @elseif($d->status == 2)
							                        <td style="text-align:center;"><span class="label label-primary">Sedang Dilaksanakan</span></td>
                                                    @elseif($d->status == 1)
							                        <td style="text-align:center;"><span class="label label-danger">Batal</span></td>
                                                    @else
                                                    <td style="text-align:center;"><span class="label label-default">Terjadwal</span></td>
                                                    @endif
												</tr>
                                                @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="5" style="text-align:center;">Tidak Ada Kegiatan Pelatihan</td>
                                                    </tr>
                                                @endif
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
				   </div>
                </div>
			</div>

@endsection

@push('myscript')

@endpush
