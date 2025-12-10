<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<title>Siap-Balatkop Kalsel</title>
	<meta name="description" content="Sistem Informasi Agenda Pendidikan dan Pelatihan SDM Koperasi dan Usaha Kecil" />
	<meta name="keywords" content="Balai Pelatihan Koperasi dan Usaha Kecil Prov. Kalimantan Selatan" />
	<meta name="author" content="Balatkop-UK"/>
    <link rel="shortcut icon" href="favicon.ico">
	<link rel="icon" href="{{ asset('favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('login/style.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="material-logo">
                    <div class="logo-layers">
                        <img src="{{ asset('login/Logo-Login.png') }}" alt="Provinsi Kalsel">
                    </div>
                </div>
                <h2>Sign in</h2>
                <p>to continue to your account</p>
                @php
                    $messagewarning = Session::get('warning');
                @endphp
                @if (Session::get('warning'))
                <br>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Username atau Password Salah !
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                @endif

            </div>

            <form class="login-form" id="loginForm" action="/proseslogin" method="post">
                @csrf
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" name="username" required="required">
                        <label for="Username">Username</label>
                        <div class="input-line"></div>
                        <div class="ripple-container"></div>
                    </div>
                    <span class="error-message" id="emailError"></span>
                </div>

                <div class="form-group">
                    <div class="input-wrapper password-wrapper">
                        <input type="password" name="password" required="required">
                        <label for="password">Password</label>
                        <div class="input-line"></div>
                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                            <div class="toggle-ripple"></div>
                            <span class="toggle-icon"></span>
                        </button>
                        <div class="ripple-container"></div>
                    </div>
                    <span class="error-message" id="passwordError"></span>
                </div>

                <div class="form-group">
                    <div class="input-wrapper select">
                        <select name="tahun" required="required">
                            <option value=""></option>
                              @foreach ($tahun as $d)
                             <option value="{{ $d->id_tahun }}">{{ $d->tahun }}</option>
                             @endforeach
                        </select>
                        <label for="Tahun Anggaran">Tahun Anggaran</label>
                        <div class="input-line"></div>
                        <div class="ripple-container"></div>
                    </div>
                    <span class="error-message" id="emailError"></span>
                </div>

                <button type="submit" class="login-btn material2-btn">
                    <div class="btn-ripple"></div>
                    <span class="btn-text">SIGN IN</span>
                    <div class="btn-loader">
                        <svg class="loader-circle" viewBox="0 0 50 50">
                            <circle class="loader-path" cx="25" cy="25" r="12" fill="none" stroke="currentColor" stroke-width="3"/>
                        </svg>
                    </div>
                </button>
            </form>

            <div class="signup-link">
                <p>SIAP - <a class="create-account">Balatkop Prov.Kalsel</a></p>
            </div>

        </div>
    </div>



</body>
</html>
