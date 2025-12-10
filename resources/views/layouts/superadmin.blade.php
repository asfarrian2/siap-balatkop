<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<title>Siap-Balatkop Kalsel</title>
	<meta name="description" content="Sistem Informasi Agenda Pendidikan dan Pelatihan SDM Koperasi dan Usaha Kecil" />
	<meta name="keywords" content="Balai Pelatihan Koperasi dan Usaha Kecil Prov. Kalimantan Selatan" />
	<meta name="author" content="Balatkop-UK"/>

	<!-- Favicon -->
	<link rel="shortcut icon" href="favicon.ico">
	<link rel="icon" href="{{ asset('favicon.png') }}" type="image/x-icon">

	<!-- Morris Charts CSS -->
    <link href="{{ asset('vendors/bower_components/morris.js/morris.css')}}" rel="stylesheet" type="text/css"/>

	<!-- Data table CSS -->
	<link href="{{ asset('vendors/bower_components/datatables/media/css/jquery.dataTables.min.css')}}" rel="stylesheet" type="text/css"/>

	<link href="{{ asset('vendors/bower_components/jquery-toast-plugin/dist/jquery.toast.min.css')}}" rel="stylesheet" type="text/css">

	<!-- Custom CSS -->
	<link href="{{ asset('dist/css/style.css')}}" rel="stylesheet" type="text/css">
</head>

<body>
	<!-- Preloader -->
	<div class="preloader-it">
		<div class="la-anim-1"></div>
	</div>
	<!-- /Preloader -->
    <div class="wrapper theme-1-active pimary-color-green">
		<!-- Top Menu Items -->
		<nav class="navbar navbar-inverse navbar-fixed-top">
			<div class="mobile-only-brand pull-left">
				<div class="nav-header pull-left">
					<div class="logo-wrap">
						<a href="/superadmin/home">
							<img class="brand-img" src="{{ asset('dist/img/logo.png')}}" alt="brand"/>
							<span class="brand-text">Siap-Balatkop</span>
						</a>
					</div>
				</div>
				<a id="toggle_nav_btn" class="toggle-left-nav-btn inline-block ml-20 pull-left" href="javascript:void(0);"><i class="zmdi zmdi-menu"></i></a>
				<a id="toggle_mobile_search" data-toggle="collapse" data-target="#search_form" class="mobile-only-view" href="javascript:void(0);"><i class="zmdi zmdi-search"></i></a>
				<a id="toggle_mobile_nav" class="mobile-only-view" href="javascript:void(0);"><i class="zmdi zmdi-more"></i></a>
			</div>
			<div id="mobile_only_nav" class="mobile-only-nav pull-right">
				<ul class="nav navbar-right top-nav pull-right">
					<li class="dropdown auth-drp">
						<a href="#" class="dropdown-toggle pr-0" data-toggle="dropdown"><img src="{{asset('dist/img/user1.png')}}" alt="user_auth" class="user-auth-img img-circle"/></a>
						<ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">
							<li>
								<a href="profile.html"><i class="zmdi zmdi-account"></i><span>Profile</span></a>
							</li>
							<li class="divider"></li>
							<li>
								<a href="/proseslogout"><i class="zmdi zmdi-power"></i><span>Log Out</span></a>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</nav>
		<!-- /Top Menu Items -->

		<!-- Left Sidebar Menu -->
		<div class="fixed-sidebar-left">
			<ul class="nav navbar-nav side-nav nicescroll-bar">
				<li class="navigation-header">
					<span>Halaman Utama</span>
					<i class="zmdi zmdi-more"></i>
				</li>
                <li>
					<a href="/superadmin/home" class="{{ Request::is('superadmin/home') ? 'active' : '' }}"><div class="pull-left"><i class="fa fa-home mr-20"></i><span class="right-nav-text">Home</span></div><div class="clearfix"></div></a>
				</li>
				<li><hr class="light-grey-hr mb-10"/></li>
				<li class="navigation-header">
					<span>Master</span>
					<i class="zmdi zmdi-more"></i>
				</li>
                <li>
					<a href="/superadmin/seksi" class="{{ Request::is('superadmin/seksi') ? 'active' : '' }}"><div class="pull-left"><i class="fa fa-sitemap mr-20"></i><span class="right-nav-text">Seksi</span></div><div class="clearfix"></div></a>
				</li>
                <li>
					<a href="/superadmin/tahunanggaran" class="{{ Request::is('superadmin/tahunanggaran') ? 'active' : '' }}"><div class="pull-left"><i class="fa fa-calendar mr-20"></i><span class="right-nav-text">Tahun Anggaran</span></div><div class="clearfix"></div></a>
				</li>
                <li>
					<a href="/superadmin/user" class="{{ Request::is('superadmin/user') ? 'active' : '' }}"><div class="pull-left"><i class="fa fa-users mr-20"></i><span class="right-nav-text">User</span></div><div class="clearfix"></div></a>
				</li>
                <li><hr class="light-grey-hr mb-10"/></li>
                <li class="navigation-header">
					<span>Transaksi</span>
					<i class="zmdi zmdi-more"></i>
				</li>
                <li>
					<a href="/diklat" class="{{ Request::is('diklat') ? 'active' : '' }}"><div class="pull-left"><i class="fa fa-graduation-cap mr-20"></i><span class="right-nav-text">Agenda Diklat</span></div><div class="clearfix"></div></a>
				</li>
                <li><hr class="light-grey-hr mb-10"/></li>
                <li class="navigation-header">
					<span>Output</span>
					<i class="zmdi zmdi-more"></i>
				</li>
                <li>
					<a href="/laporan" class="{{ Request::is('laporan') ? 'active' : '' }}"><div class="pull-left"><i class="fa fa-print mr-20"></i><span class="right-nav-text">Laporan</span></div><div class="clearfix"></div></a>
				</li>
			</ul>
		</div>
		<!-- /Left Sidebar Menu -->

        <!-- Main Content -->
		<div class="page-wrapper">
        @yield('content')

			<!-- Footer -->
			<footer class="footer container-fluid pl-30 pr-30">
				<div class="row">
					<div class="col-sm-12">
						<p>2025 &copy; Sistem Informasi Agenda Pendidikan dan Pelatihan SDM Koperasi dan Usaha Kecil. by Balai Pelatihan Koperasi dan Usaha Kecil Provinsi Kalimantan Selatan</p>
					</div>
				</div>
			</footer>
			<!-- /Footer -->

		</div>
        <!-- /Main Content -->

    </div>
    <!-- /#wrapper -->

	<!-- JavaScript -->

    <!-- jQuery -->
    <script src="{{asset('vendors/bower_components/jquery/dist/jquery.min.js')}}"></script>

    <!-- Bootstrap Core JavaScript -->
	<script src="{{asset('vendors/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>

	<script src="{{asset('dist/js/modal-data.js')}}"></script>

     @stack('myscript')

    <!-- Data table JavaScript -->
	<script src="{{asset('vendors/bower_components/datatables/media/js/jquery.dataTables.min.js')}}"></script>
	<script src="{{asset('dist/js/dataTables-data.js')}}"></script>

	<!-- Slimscroll JavaScript -->
	<script src="{{asset('dist/js/jquery.slimscroll.js')}}"></script>

	<!-- Fancy Dropdown JS -->
	<script src="{{asset('dist/js/dropdown-bootstrap-extended.js')}}"></script>

	<!-- Init JavaScript -->
	<script src="{{asset('dist/js/init.js')}}"></script>



</body>

</html>
