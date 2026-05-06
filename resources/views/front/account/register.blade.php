@extends('front.layouts.app')
@section('title')
<title>Register Page</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/login.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/login-responsive.css')}}">

<style>
	
	section.new-login .logged form{
	width: 600px;
	}
	section.new-login .logged .social-icons .icons {
	gap: 70px;
	justify-content: center;
	}
	section.new-login .logged .social-icons{
	left:30px;
	}
</style>
@endsection
@section('content')
<section class="banner d-none">
	<div class="banner-title">
		<!-- <h1>Login Page</h1>  -->
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Register</li>
				</ol>
			</div>
		</div>
	</section>
</section>
<section class="new-login">
	<div class="container">
		<!-- error message code start -->
		@if(Session::has('success'))
		<div class="col-md-12">
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				{{Session::get('success')}}
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		</div>
		@endif
		@if(Session::has('error'))
		<div class="col-md-12">
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				{{Session::get('error')}}
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		</div>
		@endif
		<!-- error message code ended -->
		<div class="logged">
			<form action="" method=""  name="registrationForm" id="registrationForm">
				@csrf
				<div class="social-icons">
					<h3>Register Now</h3>
					<div class="icons">
						<a href="#"><i class="fa-brands fa-instagram"></i></a>
						<a href="#"><i class="fa-brands fa-facebook"></i></a>
						<a href="#"><i class="fa-brands fa-youtube"></i></a> 
						<a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
					</div>
				</div>
				<div class="row">
					<div class="col-6">
						<div class="form-group">
							<input type="text" class="form-control" placeholder="Name" id="name" name="name">
							<p></p>
							<i class="fa-regular fa-user"></i>
						</div>
					</div>
					<div class="col-6">
						<div class="form-group">
							<input type="text" class="form-control" placeholder="Email" id="email" name="email">
							<p></p>
							<i class="fa-regular fa-envelope"></i>
						</div>
					</div>
					<div class="col-6">
						<div class="form-group">
							<input type="text" class="form-control" placeholder="Phone" id="phone" name="phone">
							<p></p>
							<i class="fa-solid fa-phone-volume"></i>
						</div>
					</div>
					<div class="col-6">
						<div class="form-group">
							<input type="password" class="form-control" placeholder="Password" id="password" name="password">
							<p></p>
							<i class="fa-solid fa-lock"></i>
						</div>
					</div>
					<div class="col-12">
						<div class="form-group">
							<input type="password" class="form-control" placeholder="Confirm Password" id="password_confirmation" name="password_confirmation">
							<p></p>
							<i class="fa-solid fa-lock"></i>
						</div>
					</div>
				</div>
				<button type="submit" class="btn btn-dark btn-block btn-lg login-btn mb-4" value="Register">Register</button>
				<div class="text-center small">Already have an account? <a href="{{route("account.login")}}">Login Now</a></div>
			</form>
		</div>
	</div>
</section>
<section class="login-page d-none">
	<div class="container">
		<div class="login-form">
			<div class="row">
				<div class="col-6 ">
					<img src="https://cdn.tweov.com/media/2024/02/12180330/my-account.webp" alt="">
				</div>
				<div class="col-6 login-cont">
					<form action="" method=""  name="registrationForm" id="registrationForm">
						<h4 class="modal-title">Register Now</h4>
						<div class="form-group">
							<input type="text" class="form-control" placeholder="Name" id="name" name="name">
							<p></p>
						</div>
						<div class="form-group">
							<input type="text" class="form-control" placeholder="Email" id="email" name="email">
							<p></p>
						</div>
						<div class="form-group">
							<input type="text" class="form-control" placeholder="Phone" id="phone" name="phone">
							<p></p>
						</div>
						<div class="form-group">
							<input type="password" class="form-control" placeholder="Password" id="password" name="password">
							<p></p>
						</div>
						<div class="form-group">
							<input type="password" class="form-control" placeholder="Confirm Password" id="password_confirmation" name="password_confirmation">
							<p></p>
						</div>
						<div class="form-group small">
							<!-- <a href="#" class="forgot-link">Forgot Password?</a> -->
						</div>
						<button type="submit" class="btn btn-dark btn-block btn-lg" value="Register">Register</button>
					</form>
					<div class="text-center small">Already have an account? <a href="{{route("account.login")}}">Login Now</a></div>
					<div class="social-media">
						<a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
						<a href="#"><i class="fa-brands fa-instagram"></i></a>
						<a href="#"><i class="fa-brands fa-youtube"></i></a>
						<a href="#"><i class="fa-brands fa-facebook"></i></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- about delivery section -->
<section class="about-order">
	<div class="container-fluid">
		<div class="row">
			<div class="col-3">
				<div class="abt-delivery">
					<div class="del-img">
						<img src="{{asset('front-assets/images/same-delivery.png')}}" alt="">
					</div>
					<div class="del-cont">
						<h6>SAME DAY DELIVERY</h6>
						<p>Aenean tincidunt diam vestibulum Massa elementum porttitor.</p>
					</div>
				</div>
			</div>
			<div class="col-3">
				<div class="abt-delivery">
					<div class="del-img">
						<img src="{{asset('front-assets/images/support-team.png')}}" alt="">
					</div>
					<div class="del-cont">
						<h6>24/7 CUSTOMER SUPPORT</h6>
						<p>Mauris interdum enim venenatis sedsagittis tellus fringilla.</p>
					</div>
				</div>
			</div>
			<div class="col-3">
				<div class="abt-delivery">
					<div class="del-img">
						<img src="{{asset('front-assets/images/secure-checkout.png')}}" alt="">
					</div>
					<div class="del-cont">
						<h6>100% SECURED CHECKOUT</h6>
						<p>Nulla non massa sodales, consequat turpis eget.</p>
					</div>
				</div>
			</div>
			<div class="col-3">
				<div class="abt-delivery">
					<div class="del-img">
						<img src="{{asset('front-assets/images/return	.png')}}" alt="">
					</div>
					<div class="del-cont">
						<h6>30 DAYS FREE RETURNS</h6>
						<p>Mauris interdum enim venenatis sedsagittis tellus fringilla.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
@section('customJs')
<script>
	$("#registrationForm").submit(function(event){
	   event.preventDefault();
	
	    $.ajax({
	        url: '{{route("account.processRegister")}}',
	        type: 'post',
	        data: $(this).serializeArray(),
	        datatype: 'json',
	        success: function(response){
	 
	            var errors = response.errors;
	           if(response.status == false){
	            if(errors.name){
	                $("#name").siblings("p").addClass('invalid-feedback').html(errors.name);
	                $("#name").addClass('is-invalid');
	            }else{
	                
	                $("#name").siblings("p").removeClass('invalid-feedback').html('');
	                $("#name").removeClass('is-invalid');
	            }
	            if(errors.phone){
	                $("#phone").siblings("p").addClass('invalid-feedback').html(errors.phone);
	                $("#phone").addClass('is-invalid');
	            }else{
	                
	                $("#name").siblings("p").removeClass('invalid-feedback').html('');
	                $("#name").removeClass('is-invalid');
	            }
	
	            // for email
	            if(errors.email){
	                $("#email").siblings("p").addClass('invalid-feedback').html(errors.email);
	                $("#email").addClass('is-invalid');
	            }else{
	                
	                $("#email").siblings("p").removeClass('invalid-feedback').html('');
	                $("#email").removeClass('is-invalid');
	            }
	            // for password
	            if(errors.password){
	                $("#password").siblings("p").addClass('invalid-feedback').html(errors.password);
	                $("#password").addClass('is-invalid');
	            }else{
	                
	                $("#password").siblings("p").removeClass('invalid-feedback').html('');
	                $("#password").removeClass('is-invalid');
	            }
	           }else{
	                $("#name").siblings("p").removeClass('invalid-feedback').html('');
	                $("#name").removeClass('is-invalid');
	
	                $("#email").siblings("p").removeClass('invalid-feedback').html('');
	                $("#email").removeClass('is-invalid');
	
	                $("#password").siblings("p").removeClass('invalid-feedback').html('');
	                $("#password").removeClass('is-invalid');
	
	                window.location.href = "{{route('account.login')}}"
	           }
	        },
	            error: function(jqxhr, exception){
	                console.log("Something Went Wrong");
	            },
	    });
	});
	
</script>
@endsection

