@extends('front.layouts.app')
@section('title')
<title>Login</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/login.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/login-responsive.css')}}">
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
					<li class="breadcrumb-item active">Login</li>
				</ol>
			</div>
		</div>
	</section>
</section>



<section class="new-login">
	<div class="container">
		<div class="logged">
			<!-- error message code start -->
		@if(Session::has('success'))
            <div class="col-md-4 mb-5">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{Session::get('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @if(Session::has('error'))
            <div class="col-md-4 mb-5">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{Session::get('error')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
		<!-- error message code ended -->
		<form action="{{route('account.authenticate')}}" method="post">
                        @csrf
						<div class="social-icons">
							<h3>Login</h3>
							<div class="icons">
						    <a href="#"><i class="fa-brands fa-instagram"></i></a>
							<a href="#"><i class="fa-brands fa-facebook"></i></a>
							<a href="#"><i class="fa-brands fa-youtube"></i></a> 
							<a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
							</div>

						</div>
                        <div class="form-group">
                            <input type="text" value="{{old('email')}}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" name="email" >

							<i class="fa-regular fa-envelope"></i>
                        </div>
						@error('email')
                            <p class="invalid-feedback">{{$message}}</p>
                            @enderror
                        <div class="form-group">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password">
                            
							<i class="fa-solid fa-lock"></i>
                        </div>
						@error('password')
                            <p class="invalid-feedback">{{$message}}</p>
                            @enderror
                        <div class="form-group small mt-4">
                            <a href="#" class="forgot-link">Forgot Password?</a>
                        </div> 
                        <input type="submit" class="btn btn-dark btn-block btn-lg login-btn" value="Login"> 
						<div class="text-center small">Don't have an account? <a href="{{route('account.register')}}">Sign up</a></div>
             
                    </form>			

		</div>
	</div>
</section>

    <section class="login-page d-none">
        <div class="container">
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
            <div class="login-form">    
                <div class="row">
                <div class="col-6">
                        <img src="{{asset('front-assets/images/popup.jpg')}}" alt="">
                    </div>
                    <div class="col-6 login-cont">
                    <form action="{{route('account.authenticate')}}" method="post">
                        @csrf
                        <h4 class="modal-title">Welcome To KarmaPledge</h4>
                        <div class="form-group">
                            <input type="text" value="{{old('email')}}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" name="email" >
                            @error('email')
                            <p class="invalid-feedback">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password">
                            @error('password')
                            <p class="invalid-feedback">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="form-group small mt-4">
                            <a href="#" class="forgot-link">Forgot Password?</a>
                        </div> 
                        <input type="submit" class="btn btn-dark btn-block btn-lg" value="Login">              
                    </form>			
                    <div class="text-center small">Don't have an account? <a href="{{route('account.register')}}">Sign up</a></div>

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
      
</script>   

@endsection