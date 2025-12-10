@extends('layouts.superadmin')

@section('content')
            <div class="container-fluid pt-25">

				<!-- Row -->
				<div class="row">
                    <div class="col-lg-4 col-md-12 col-xs-12">
						<div class="panel panel-default card-view  pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body  pa-0">
									<div class="profile-box">
										<div class="profile-cover-pic" style="background-image: url('/dist/img/backbalai.jpg');">
										</div>
										<div class="profile-info text-center">

                                            <h5 class="block mt-10 mb-5 weight-500 capitalize-font txt-danger">Selamat Datang Di </h5>
											<h5 class="block capitalize-font pb-20">Balai Pelatihan Koperasi dan Usaha Kecil <br> Prov. Kalimantan Selatan <br><br><p>Jl. Ahmad Yani KM. 18.200 Kec. Liang Anggang Kota Banjarbaru</p><br></h5>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-8 col-md-7 col-sm-12 col-xs-12">
						<div class="panel panel-default card-view panel-refresh">
							<div class="refresh-container">
								<div class="la-anim-1"></div>
							</div>
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Jadwal Pendidikan dan Pelatihan Bulan Ini</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body row pa-0">
									<div class="table-wrap">
										<div class="table-responsive">
											<table class="table table-hover mb-0">
												<thead>
													<tr>
														<th>Campaign</th>
														<th>Client</th>
														<th>Changes</th>
														<th>Budget</th>
														<th>Status</th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td><span class="txt-dark weight-500">Facebook</span></td>
														<td>Beavis</td>
														<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>2.43%</span></span></td>
														<td>
															<span class="txt-dark weight-500">$1478</span>
														</td>
														<td>
															<span class="label label-primary">Active</span>
														</td>
													</tr>
													<tr>
														<td><span class="txt-dark weight-500">Youtube</span></td>
														<td>Felix</td>
														<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>1.43%</span></span></td>
														<td>
															<span class="txt-dark weight-500">$951</span>
														</td>
														<td>
															<span class="label label-danger">Closed</span>
														</td>
													</tr>
													<tr>
														<td><span class="txt-dark weight-500">Twitter</span></td>
														<td>Cannibus</td>
														<td><span class="txt-danger"><i class="zmdi zmdi-caret-down mr-10 font-20"></i><span>-8.43%</span></span></td>
														<td>
															<span class="txt-dark weight-500">$632</span>
														</td>
														<td>
															<span class="label label-default">Hold</span>
														</td>
													</tr>
													<tr>
														<td><span class="txt-dark weight-500">Spotify</span></td>
														<td>Neosoft</td>
														<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>7.43%</span></span></td>
														<td>
															<span class="txt-dark weight-500">$325</span>
														</td>
														<td>
															<span class="label label-default">Hold</span>
														</td>
													</tr>
													<tr>
														<td><span class="txt-dark weight-500">Instagram</span></td>
														<td>Hencework</td>
														<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>9.43%</span></span></td>
														<td>
															<span class="txt-dark weight-500">$258</span>
														</td>
														<td>
															<span class="label label-primary">Active</span>
														</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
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
									<h6 class="panel-title txt-dark">Jadwal Tahun Anggaran 2025</h6>
								</div>
							</div>
							<div class="panel-wrapper collapse in">
								<div  class="panel-body">
									<!-- START carousel-->
									<div id="carousel-example-captions" data-ride="carousel" data-interval="15000" class="carousel slide mt-40">
										<div role="listbox" class="carousel-inner">
										   <div class="item active">
											  <div class="table-wrap">
									        	<div class="table-responsive">
									        		<table class="table table-hover mb-0">
									        			<thead>
									        				<tr>
									        					<th>Campaign</th>
									        					<th>Client</th>
									        					<th>Changes</th>
									        					<th>Budget</th>
									        					<th>Status</th>
									        				</tr>
									        			</thead>
									        			<tbody>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Facebook</span></td>
									        					<td>Beavis</td>
									        					<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>2.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$1478</span>
									        					</td>
									        					<td>
									        						<span class="label label-primary">Active</span>
									        					</td>
									        				</tr>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Youtube</span></td>
									        					<td>Felix</td>
									        					<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>1.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$951</span>
									        					</td>
									        					<td>
									        						<span class="label label-danger">Closed</span>
									        					</td>
									        				</tr>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Twitter</span></td>
									        					<td>Cannibus</td>
									        					<td><span class="txt-danger"><i class="zmdi zmdi-caret-down mr-10 font-20"></i><span>-8.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$632</span>
									        					</td>
									        					<td>
									        						<span class="label label-default">Hold</span>
									        					</td>
									        				</tr>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Spotify</span></td>
									        					<td>Neosoft</td>
									        					<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>7.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$325</span>
									        					</td>
									        					<td>
									        						<span class="label label-default">Hold</span>
									        					</td>
									        				</tr>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Instagram</span></td>
									        					<td>Hencework</td>
									        					<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>9.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$258</span>
									        					</td>
									        					<td>
									        						<span class="label label-primary">Active</span>
									        					</td>
									        				</tr>
									        			</tbody>
									        		</table>
									        	</div>
									        </div>
										   </div>
										   <div class="item">
											  <img src="/dist/img/big/img2.jpg" alt="Second slide image">
											  <div class="carousel-caption">
												 <p> Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
											  </div>
										   </div>
										   <div class="item">
											  <img src="/dist/img/big/img3.jpg" alt="Third slide image">
											  <div class="carousel-caption">
												<p> Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
											  </div>
										   </div>
										</div>
										<a href="#carousel-example-captions" role="button" data-slide="prev" class="left carousel-control"> <span aria-hidden="true" class="fa fa-angle-left"></span> <span class="sr-only">Previous</span> </a> <a href="#carousel-example-captions" role="button" data-slide="next" class="right carousel-control"> <span aria-hidden="true" class="fa fa-angle-right"></span> <span class="sr-only">Next</span> </a>
									</div>
									<!-- END carousel-->
								</div>
							</div>
						</div>
				   </div>
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
						<div class="panel panel-default card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Jadwal Tahun Anggaran 2025</h6>
								</div>
							</div>
							<div class="panel-wrapper collapse in">
								<div  class="panel-body">
									<!-- START carousel-->
									<div id="carousel-example-captions" data-ride="carousel" data-interval="15000" class="carousel slide mt-40">
										<div role="listbox" class="carousel-inner">
										   <div class="item active">
											  <div class="table-wrap">
									        	<div class="table-responsive">
									        		<table class="table table-hover mb-0">
									        			<thead>
									        				<tr>
									        					<th>Campaign</th>
									        					<th>Client</th>
									        					<th>Changes</th>
									        					<th>Budget</th>
									        					<th>Status</th>
									        				</tr>
									        			</thead>
									        			<tbody>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Facebook</span></td>
									        					<td>Beavis</td>
									        					<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>2.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$1478</span>
									        					</td>
									        					<td>
									        						<span class="label label-primary">Active</span>
									        					</td>
									        				</tr>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Youtube</span></td>
									        					<td>Felix</td>
									        					<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>1.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$951</span>
									        					</td>
									        					<td>
									        						<span class="label label-danger">Closed</span>
									        					</td>
									        				</tr>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Twitter</span></td>
									        					<td>Cannibus</td>
									        					<td><span class="txt-danger"><i class="zmdi zmdi-caret-down mr-10 font-20"></i><span>-8.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$632</span>
									        					</td>
									        					<td>
									        						<span class="label label-default">Hold</span>
									        					</td>
									        				</tr>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Spotify</span></td>
									        					<td>Neosoft</td>
									        					<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>7.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$325</span>
									        					</td>
									        					<td>
									        						<span class="label label-default">Hold</span>
									        					</td>
									        				</tr>
									        				<tr>
									        					<td><span class="txt-dark weight-500">Instagram</span></td>
									        					<td>Hencework</td>
									        					<td><span class="txt-success"><i class="zmdi zmdi-caret-up mr-10 font-20"></i><span>9.43%</span></span></td>
									        					<td>
									        						<span class="txt-dark weight-500">$258</span>
									        					</td>
									        					<td>
									        						<span class="label label-primary">Active</span>
									        					</td>
									        				</tr>
									        			</tbody>
									        		</table>
									        	</div>
									        </div>
										   </div>
										   <div class="item">
											  <img src="/dist/img/big/img2.jpg" alt="Second slide image">
											  <div class="carousel-caption">
												 <p> Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
											  </div>
										   </div>
										   <div class="item">
											  <img src="/dist/img/big/img3.jpg" alt="Third slide image">
											  <div class="carousel-caption">
												<p> Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
											  </div>
										   </div>
										</div>
										<a href="#carousel-example-captions" role="button" data-slide="prev" class="left carousel-control"> <span aria-hidden="true" class="fa fa-angle-left"></span> <span class="sr-only">Previous</span> </a> <a href="#carousel-example-captions" role="button" data-slide="next" class="right carousel-control"> <span aria-hidden="true" class="fa fa-angle-right"></span> <span class="sr-only">Next</span> </a>
									</div>
									<!-- END carousel-->
								</div>
							</div>
						</div>
				   </div>
                </div>
			</div>

@endsection
