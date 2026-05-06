@extends('front.layouts.app')
@section('title')
<title>My Wishlists</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/profile.css')}}">
@endsection
@section('content')
<section class="banner">
	<div class="banner-title">
		<h1>My Wishlist</h1>
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">My Wishlists</li>
				</ol>
			</div>
		</div>
	</section>
</section>
<section class=" section-11 ">
	<div class="container  mt-5">
        <div class="col-md-12">
           @include('front.account.common.message')
        </div>
		<div class="row">
			<div class="col-md-3">
				@include('front.account.common.sidebar')
			</div>
			<div class="col-md-9">
				<div class="card">
					<div class="card-header">
						<h2 class="h5 mb-0 pt-2 pb-0">My Wishlists </h2>
					</div>
					<div class="card-body p-4">
						@if ($wishlists->isNotEmpty())
						@foreach($wishlists as $wishlist)
						<div class="d-sm-flex justify-content-between mt-lg-4 mb-4 pb-3 pb-sm-2 border-bottom">
							<div class="d-block d-sm-flex align-items-start text-center text-sm-start">
								@php
								$productImage = getProductImage($wishlist->product_id)
								@endphp
								@if(!empty($productImage))
								<img src="{{asset('uploads/products/'.$productImage->image)}}" class="img-thumbnail"  style="height:200px !important; width:200px; object-fit:cover;">
								@else
								<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
								@endif
								<div class="pt-2">
									<h3 class="product-title fs-base mb-2"><a href="shop-single-v1.html">{{$wishlist->product->title}}</a></h3>
									<div class="price mt-2">
										<span class="h5"><strong>$ {{$wishlist->product->price}}</strong></span>
										@if($wishlist->product->compare_price > 0)
										<span class="h6 text-underline"><del>$ {{$wishlist->product->compare_price}}</del></span>
										@endif
									</div>
								</div>
							</div>
							<div class="pt-2 ps-sm-3 mx-auto mx-sm-0 text-center">
								<button onclick="removeProduct({{$wishlist->product_id}})" class="btn btn-outline-danger btn-sm" type="button"><i class="fas fa-trash-alt me-2"></i>Remove</button>
							</div>
						</div>
						@endforeach
                        @else
                        <div>
                            <h3>Your Wishlist is empty.. </h3>
                        </div>
						@endif

					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
@section('customJs')
<script>
	function removeProduct(id){
	    $.ajax({
	url: '{{route("account.removeProductFromWishlist")}}',
	type: 'post',
	data: {id:id},
	datatype: 'json',
	
	success: function(response){
	
	if(response.status == true){
	window.location.href= "{{route("account.wishlist")}}";
	}
	}
	});
	}
</script>
@endsection