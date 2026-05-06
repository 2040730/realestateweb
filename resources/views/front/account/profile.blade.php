@extends('front.layouts.app')
@section('title')
<title>My Profile</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/profile.css')}}">
@endsection
@section('content')
<section class="banner">
	<div class="banner-title">
		<h1>My Profile</h1>
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">My Profile</li>
				</ol>
			</div>
		</div>
	</section>
</section>
<section class=" section-11 ">
	<div class="container  mt-5">
		<div class="row">
			<div class="col-md-3">
				@include('front.account.common.sidebar')
			</div>
			<div class="col-md-9">
				<div class="col-12">
					@include('front.account.common.message')
				</div>
				<div class="card">
					<div class="card-header">
						<h2 class="h5 mb-0 pt-2 pb-2">Personal Information</h2>
					</div>
					<form action="" name="profileForm" id="profileForm">
						<div class="card-body p-4">
							<div class="row">
								<div class="mb-3">
									<label for="name">Name</label>
									<input value="{{$user->name}}" type="text" name="name" id="name" placeholder="Enter Your Name" class="form-control">
									<p></p>
								</div>
								<div class="mb-3">
									<label for="email">Email</label>
									<input value="{{$user->email}}"  type="text" name="email" id="email" placeholder="Enter Your Email" class="form-control">
									<p></p>
								</div>
								<div class="mb-3">
									<label for="phone">Phone</label>
									<input value="{{$user->phone}}"  type="text" name="phone" id="phone" placeholder="Enter Your Phone" class="form-control">
									<p></p>
								</div>
								{{--
								<div class="mb-3">                                    
									<label for="phone">Address</label>
									<textarea name="address" id="address" class="form-control" cols="30" rows="5" placeholder="Enter Your Address"></textarea>
								</div>
								--}}
								<div class="d-flex">
									<button class="btn btn-dark">Update</button>
								</div>
							</div>
						</div>
					</form>
				</div>

                <!-- address update -->

                <div class="card mt-5">
					<div class="card-header">
						<h2 class="h5 mb-0 pt-2 pb-2">Address</h2>
					</div>
					<form action="" name="addressForm" id="addressForm" class="d-none">
						<div class="card-body p-4">
							<div class="row">
								<div class="col-md-6 mb-3">
									<label for="name">First Name</label>
									<input value="{{ (!empty($address)) ? $address->first_name : '' }}" type="text" name="first_name" id="first_name" placeholder="Enter Your First Name" class="form-control">
									<p></p>
								</div>
                                <div class="col-md-6 mb-3">
									<label for="name">Last Name</label>
									<input value="{{ (!empty($address)) ? $address->last_name : '' }}" type="text" name="last_name" id="last_name" placeholder="Enter Your Last Name" class="form-control">
									<p></p>
								</div>
								<div class="col-md-6 mb-3">
									<label for="email">Email</label>
									<input value="{{ (!empty($address)) ? $address->email : '' }}"  type="text" name="email" id="email" placeholder="Enter Your Email" class="form-control">
									<p></p>
								</div>
								<div class="col-md-6 mb-3">
									<label for="phone">Mobile</label>
									<input value="{{ (!empty($address)) ? $address->mobile : '' }}"  type="text" name="mobile" id="mobile" placeholder="Enter Your Phone" class="form-control">
									<p></p>
								</div>
                                <div class="col-md-12 mb-3">
									<label for="phone">Country</label>
                                    <select name="country_id" id="country_id" class="form-control">
                                        <option value="">Select A Country</option>
                                        @if($countries->isNotEmpty())
                                        @foreach($countries as $country)
                                        <option {{(!empty($address) && $address->country_id = $country->id ) ? 'selected' : '' }} value="{{$country->id}}"> {{$country->name}} </option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <p></p>
								</div>
								
								<div class="col-md-12 mb-3">                                    
									<label for="phone">Address</label>
									<textarea value="{{ (!empty($address)) ? $address->address : '' }}" name="address" id="address" class="form-control" cols="30" rows="5" placeholder="Enter Your Address"></textarea>
								</div>

                                <div class="col-md-6 mb-3">                                    
									<label for="phone">State</label>
									<input  value="{{ (!empty($address)) ? $address->state : '' }}"  type="text" name="state" id="state" placeholder="state" class="form-control">
								</div>
                                <div class="col-md-6 mb-3">                                    
									<label for="phone">City</label>
									<input value="{{ (!empty($address)) ? $address->city : '' }}"  type="text" name="city" id="city" placeholder="City" class="form-control">
								</div>
                                <div class="col-md-6 mb-3">                                    
									<label for="phone">Appartment</label>
									<input value="{{ (!empty($address)) ? $address->appartment : '' }}"  type="text" name="appartment" id="appartment" placeholder="Appartment" class="form-control">
								</div>
                                <div class="col-md-6 mb-3">                                    
									<label for="phone">Zip Code</label>
									<input value="{{ (!empty($address)) ? $address->zip : '' }}"  type="text" name="zip" id="zip" placeholder="Zip Code" class="form-control">
								</div>
								<div class="d-flex">
									<button class="btn btn-dark">Update</button>
								</div>
							</div>
						</div>
					</form>
				</div>

			</div>
		</div>
	</div>
</section>
@endsection
@section('customJs')
<script>
	$("#profileForm").submit(function(event){
	    event.preventDefault();
	
	    $.ajax({
	        url: '{{route('account.updateProfile')}}',
	        type: 'post',
	        data: $(this).serializeArray(),
	        dataType: 'json',
	        success:function(response){
	            if(response.status == true){
	
	                window.location.href="{{route('account.profile')}}";
	                $("#name").removeClass('is-invalid').siblings('p').html(errors.name).removeClass('invalid-feedback');
	                $("#email").removeClass('is-invalid').siblings('p').html(errors.email).removeClass('invalid-feedback');
	                $("#phone").removeClass('is-invalid').siblings('p').html(errors.phone).removeClass('invalid-feedback');    
	
	            }else{
	                var errors = response.errors;
	                if(errors.name){
	                    $("#name").addClass('is-invalid').siblings('p').html(errors.name).addClass('invalid-feedback');
	                }else{
	                    $("#name").removeClass('is-invalid').siblings('p').html(errors.name).removeClass('invalid-feedback');
	                }
	
	                if(errors.name){
	                    $("#email").addClass('is-invalid').siblings('p').html(errors.email).addClass('invalid-feedback');
	                }else{
	                    $("#email").removeClass('is-invalid').siblings('p').html(errors.email).removeClass('invalid-feedback');
	                }
	
	                if(errors.name){
	                    $("#phone").addClass('is-invalid').siblings('p').html(errors.phone).addClass('invalid-feedback');
	                }else{
	                    $("#phone").removeClass('is-invalid').siblings('p').html(errors.phone).removeClass('invalid-feedback');
	                }
	            }
	        }
	    });
	    
	});
</script>
@endsection