<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Favicon -->
  <link href="{{ asset('img/mdb-favicon.ico') }}" rel="stylesheet">

	<!-- Stylesheets
	============================================= -->

  <!-- Font Awesome - Icons -->
  <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->
  <link rel="stylesheet"href="{{ asset('fontawesome_6.0.0/css/all.min.css') }}"/>

  <!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,400i,700|Poppins:300,400,500,600,700|PT+Serif:400,400i&display=swap" rel="stylesheet" type="text/css" />
  {{-- <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap"/> --}}

  
  <!-- MDB Pro 8.2.0 -->
  <link rel="stylesheet" href="{{ asset('css/mdb.pro.css') }}" />

  <!-- CANVAS 6.6.5 CSS -->
  <link rel="stylesheet" href="{{ asset('css/mdb.pro.css') }}" />
	<link rel="stylesheet" href="{{ asset('css/login-min.css') }}" type="text/css" />

  

  <!-- Custom Styles -->
	<link rel="stylesheet" href="{{ asset('css/mystyle.css') }}" type="text/css" />

	
	<meta name="viewport" content="width=device-width, initial-scale=1" />

	<!-- Document Title
	============================================= -->
	<title>Login - App Name | RS UNS</title>

</head>

<body class="stretched">

	<!-- Document Wrapper
	============================================= -->
	<div id="wrapper" class="clearfix">

		<!-- Content
		============================================= -->
		<section id="content">
			<div class="content-wrap py-0">

				<div class="section p-0 m-0 h-100 position-absolute" style="background: linear-gradient(
          rgba(64, 64, 64, 0.40), 
          rgba(64, 64, 64, 0.40)
        ), url({{ asset('img/rsuns-building-02.jpg') }}) center center no-repeat; background-size: cover;"></div>

        <!-- rsuns-building.jpg -->

				<div class="section bg-transparent min-vh-100 p-0 m-0">
					<div class="vertical-middle">
						<div class="container-fluid py-5 mx-auto">
							<div class="center logo-bounce">
								<a href="/"><img src="{{ asset('img/rs-uns-logo.png') }}" alt="RS UNS Logo" width="200" height="200" class="rounded-circle mb-3"></a>
							</div>

							<div class="card mx-auto rounded-3 border-0" style="max-width: 400px; background-color: rgba(255,255,255,0.93);">
								<div class="card-body" style="padding: 40px;">
                  @include('layouts.partials.alerts')
									<form id="login-form" name="login-form" class="mb-0" action="{{ route('login.post') }}" method="POST">
                    @csrf
										<h3>Login to your Account</h3>

										<div class="row">

                      <div class="input-group mb-3">
                        <input type="username" name="username" class="form-control" placeholder="Username" required>
                        <span class="input-group-text"><span class="fas fa-user"></span>
                      </div>

                      <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <span class="input-group-text"><span class="fas fa-lock"></span>
                      </div>

											<div class="col-12 form-group">
												<button type="submit" class="button button-3d button-black m-0" id="login-form-submit" name="login-form-submit" value="login">Login</button>
												<a href="#" class="float-end">Forgot Password?</a>
											</div>
										</div>
									</form>

									<div class="line line-sm"></div>

									<div class="w-100 text-center">
										<h4 style="margin-bottom: 15px;">Don't have an account?</h4>
										<!-- <a href="#" class="button button-rounded si-facebook si-colored">Re</a>
										<span class="d-none d-md-inline-block">or</span>
										<a href="#" class="button button-rounded si-twitter si-colored">Twitter</a> -->
                    <a href="#" class="button button-rounded bg-primary" style="--bs-bg-opacity: .6;" >Register</a>

									</div>
								</div>
							</div>

							<div class="text-center dark mt-3">
                <small>Crafted with <i class="fa-solid fa-pizza-slice"></i> &nbsp; of RS UNS</small>
                <br/>
                <small>&copy; 2016 - <?php echo Date('Y')?> All Rights Reserved</small>
              </div>

              
						</div>
					</div>
				</div>

			</div>
		</section><!-- #content end -->

	</div><!-- #wrapper end -->

	<!-- Go To Top
	============================================= -->
	<div id="gotoTop" class="icon-angle-up"></div>

	<!-- JavaScripts
	============================================= -->
	{{-- <script src="js/jquery.js"></script> --}}
	{{-- <script src="js/plugins.min.js"></script> --}}

	<!-- Footer Scripts
	============================================= -->
	{{-- <script src="js/functions.js"></script> --}}

</body>
</html>