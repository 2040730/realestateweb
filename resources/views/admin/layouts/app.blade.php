<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Elegance Executive :: Administrative Panel</title>
		<!-- Google Font: Source Sans Pro -->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
		<!-- Font Awesome -->
		<link rel="stylesheet" href="{{asset('admin-assets/plugins/fontawesome-free/css/all.min.css')}}">
		<!-- Theme style -->
		<link rel="stylesheet" href="{{asset('admin-assets/css/adminlte.min.css')}}">
		<link rel="stylesheet" href="{{asset('admin-assets/css/custom.css')}}">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- aos animation -->
		<link rel="stylesheet" href="https://unpkg.com/aos@2.3.0/dist/aos.css">
		<!-- admin panel design css -->
		<link rel="icon" type="image/x-icon" href="{{asset('front-assets/images/fav.png')}}">

		<link rel="stylesheet" href="{{asset('front-assets/css/admin-panel.css')}}">


		<!-- image dropzone -->
		<link rel="stylesheet" href="{{asset('admin-assets/plugins/dropzone/min/dropzone.min.css')}}">

		<!-- for external html editor -->
		<link rel="stylesheet" href="{{asset('admin-assets/plugins/summernote/summernote.min.css')}}">
		<link rel="stylesheet" href="{{asset('admin-assets/plugins/select2/css/select2.min.css')}}">
		<link rel="stylesheet" href="{{asset('admin-assets/css/datetimepicker.css')}}">

		@yield('css')

		<meta name="csrf-token" content="{{ csrf_token() }}">
	</head>
	<body class="hold-transition sidebar-mini">
	<!-- <div class="loader">
    <div class="loader-slide">
		<img src="{{asset('front-assets/images/loader.svg')}}" alt="">
	</div>
</div> -->

		<!-- Site wrapper -->
		<div class="wrapper">
			<!-- Navbar -->
			<nav class="main-header navbar navbar-expand navbar-white navbar-light">
				<!-- Right navbar links -->
				<ul class="navbar-nav">
					<li class="nav-item">
					  	<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fa-solid fa-bars-staggered"></i></a>
					</li>					
				</ul>
				<div class="navbar-nav pl-2">
					<!-- <ol class="breadcrumb p-0 m-0 bg-white">
						<li class="breadcrumb-item active">Dashboard</li>
					</ol> -->
				</div>
				
				<ul class="navbar-nav ml-auto">
				<li class="nav-item">
					<a class="nav-link" href="{{route('front.home')}}" >
					<i class="fa-solid fa-globe"></i>
						</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" data-widget="fullscreen" href="#" role="button">
						
					<i class="fa-solid fa-share-from-square"></i>
						</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="mailto: wd@indivation.in" role="button">
					<i class="fa-solid fa-envelope-open-text"></i>
						</a>
					</li>
					
					<li class="nav-item">
						<a class="nav-link" data-widget="fullscreen" href="#" role="button">
							<i class="fas fa-expand-arrows-alt"></i>
						</a>
					</li>
				
					<li class="nav-item dropdown">
						<a class="nav-link p-0 pr-3" data-toggle="dropdown" href="#">
							<img src="{{asset('front-assets/images/developer.jpg')}}" class='img-circle elevation-2' width="40" height="40" alt="">
						</a>
						<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-3">
							<h4 class="h4 mb-0">{{ Auth::guard('admin')->user()->name}}</h4>
							<div class="mb-3">{{ Auth::guard('admin')->user()->email}}</div>
							<div class="dropdown-divider"></div>
							<a href="#" class="dropdown-item">
								<i class="fas fa-user-cog mr-2"></i> Settings								
							</a>
							<div class="dropdown-divider"></div>
							<a href="#" class="dropdown-item">
								<i class="fas fa-lock mr-2"></i> Change Password
							</a>
							<div class="dropdown-divider"></div>
							<a href="{{ route('admin.logout') }}" class="dropdown-item text-danger">
								<i class="fas fa-sign-out-alt mr-2"></i> Logout 						
							</a>							
						</div>
					</li>
				</ul>
			</nav>
			<!-- /.navbar -->
		<!-- main sidebar -->
        @include('admin.layouts.sidebar')
			<!-- Content Wrapper. Contains page content -->
			<div class="content-wrapper">
				<!-- Content Header (Page header) -->

                @yield('content')

				<!-- /.content -->
			</div>
			<!-- /.content-wrapper -->
			<footer class="main-footer">
				
				<strong>Copyright &copy; 2014-2022 AmazingShop All rights reserved.
			</footer>
			
		</div>
		<!-- ./wrapper -->
		<!-- jQuery -->
		<script src="https://unpkg.com/aos@2.3.0/dist/aos.js"></script>
		<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js') }}"></script>
		<!-- Bootstrap 4 -->
		<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
		<!-- image dropzone -->
		<script src="{{ asset('admin-assets/plugins/dropzone/min/dropzone.min.js') }}"></script>
		<!-- for external html editor -->
		<script src="{{ asset('admin-assets/plugins/summernote/summernote.min.js') }}"></script>
		<script src="{{ asset('admin-assets/plugins/select2/js/select2.min.js') }}"></script>


		<!-- AdminLTE App -->
		<script src="{{ asset('admin-assets/js/adminlte.min.js') }}"></script>
		<!-- AdminLTE for demo purposes -->
		<script src="{{ asset('admin-assets/js/demo.js') }}"></script>
		<script src="{{ asset('admin-assets/js/datetimepicker.js') }}"></script>


        <script type="text/javascript">
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});
		$(document).ready(function(){
			$(".summernote").summernote({
				height:250
			})
		});
	
</script>
<script>
		AOS.init({
  duration: 1600,
});
$(document).ready(function(){
	$(window).on('load', function(){
      $('.loader').fadeOut(2000);
    });
});

</script>
        @yield('customJs')
	</body>
</html>