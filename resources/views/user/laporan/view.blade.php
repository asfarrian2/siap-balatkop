@extends('layouts.user')

@section('content')
            <div class="container-fluid pt-25">

                <!-- Row -->
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
					<div class="panel panel-default card-view">
						<div class="panel-heading">
							<div class="pull-left">
								<h6 class="panel-title txt-dark">LAPORAN JADWAL DIKLAT</h6>
							</div>
							<div class="clearfix"></div>
						</div>
						<div class="panel-wrapper collapse in">
							<div class="panel-body">
								<div class="form-wrap">
									<form action="/laporan/cetak" method="POST" target="_BLANK">
										@csrf
										<div class="form-group">
											<label class="control-label mb-10 text-left">Seksi :</label>
											<select class="form-control" name="seksi">
                                               <option value="">- Pilih Seksi -</option>
                                                @foreach ($seksi as $d)
                                            		<option value="{{ Crypt::encrypt($d->id_seksi) }}">{{$d->seksi }}</option>
                                        		@endforeach
                                            </select>
										</div>
                                        <div class="form-group">
                                        <button type="submit" class="btn btn-primary">Cetak</button>
										</div>
									</form>
								</div>
							</div>
						</div>
				    </div>
                </div>
			</div>

@endsection

@push('myscript')

@endpush
