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
									<form>
										<div class="form-group">
											<label class="control-label mb-10 text-left">Bulan :</label>
											<select class="form-control" name="id_tahun" required>
                                               <option value="">- Pilih Bulan -</option>
                                               <option value="1">Januari</option>
                                               <option value="2">Februari</option>
                                               <option value="3">Maret</option>
                                               <option value="4">April</option>
                                               <option value="5">Mei</option>
                                               <option value="6">Juni</option>
                                               <option value="7">Juli</option>
                                               <option value="8">Agustus</option>
                                               <option value="9">September</option>
                                               <option value="10">Oktober</option>
                                               <option value="11">November</option>
                                               <option value="12">Desember</option>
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
