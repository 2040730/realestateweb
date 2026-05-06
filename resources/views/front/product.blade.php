@extends('front.layouts.app')
@section('title')
<title>{{$product->title}}</title>
@endsection
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
<link rel="stylesheet" href="{{asset('front-assets/css/product-detail.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/product-detail-responsive.css')}}">
@endsection
@section('content')
		<!-- property-details section -->
		<section class="detail-sec">
			<div class="container">
				<div class="row">
					<div class="col-8 ">
					<div class="owl-carousel" id="product-image">
						@if($product->product_images)
						@foreach($product->product_images as $key=> $productImage)
						<div class="item mb-3">
							<a href="{{asset('uploads/products/' .$productImage->image)}}" data-fancybox="gallery">
							<img src="{{asset('uploads/products/' .$productImage->image)}}" alt="Image Gallery">
							</a>
						</div>
						@endforeach
						@endif
					</div>
						<div class="prop-details">
							<div class="prop-details-content">
								<div class="prop-details-title">
									<h2>{{$product->title}}</h2>
									<p><i class="fa-solid fa-building"></i> By {{$product->developer}}</p>
									<p> <i class="fa-solid fa-location-dot"></i> {{$product->location}}
									</p>
								</div>
								<hr>
								<div class="prop-details-text">
									<p><i class="fa-solid fa-bed"></i>{{$product->sku}}</p>
									<p><i class="fa-solid fa-ruler-combined"></i>{{$product->color}}</p>
								</div>
							</div>
						</div>
						<div class="overview">
							<div class="container">
								<div class="row">
									<div class="overview-cont">
										<div class="overview-heading">
											<h3>Overview of {{$product->title}}</h3>
										</div>
										<div class="row">
											<div class="col-4">
												<div class="overview-detail">
													<span>Project Area</span>
													<p>{{$product->color}}</p>
												</div>
											</div>
											<div class="col-4">
												<div class="overview-detail">
													<span>Starting From</span>
													<p>{{$product->offer}}</p>
												</div>
											</div>
											<div class="col-4">
												<div class="overview-detail">
													<span>Configurations</span>
													<p>{{$product->barcode}}</p>
												</div>
											</div>
											<div class="col-4">
												<div class="overview-detail">
												<span>Project Type</span>
													<p>{{$product->sku}}</p>
												</div>
											</div>

											<div class="col-4">
												<div class="overview-detail">
												<span>Project Status</span>
													<p>{{$product->occasion}}</p>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="description-sec">
							<div class="container">
							 <div class="description">
								<div class="description-heading">
									<h3>Description of {{$product->title}}</h3>
								</div>
								{!! $product->description !!}
								
							 </div>
                            </div>
							
						</div>
						<div class="amenities-sec">
						<h3>Amenities of {{$product->title}}</h3>
						{!! $product->material !!}
							
						</div>

						<div class="disclaimer-sec">
							<div class="container">
								<div class="row">
									<div class="col-12">
										<div class="disclaimer-head">
											<h3>Disclaimer</h3>
										</div>
										{!! $product->disclaimer !!}
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-4 sidebar">
						<div class="filter-overlay">
							<div class="get-touch">
								<h3>I AM INTERESTED</h3>
								<div class="info-sec">
									<div class="navigate-input">
										<form action="" method="post" method="post" name="contact-form" id="contact-form"
											class="cont-form">
											<input type="text" required id="name" name="name" placeholder="Name*">
											<input type="email" required id="name" name="email" placeholder="Email*">
											<input type="tel" required id="phone" name="phone" placeholder="Mobile*">
											<input type="text" required id="subject" name="subject"  placeholder="Subject*">
											<textarea required class="form-control" id="message" name="message" rows="3"
												placeholder="Message*"></textarea>
												<button class="send-btn" type="submit">Call Now
								           </button>
										</form>
									</div>
								</div>
								

							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
















<section class="product-detail-sec d-none">
@include('front.account.common.message')
	<div class="container-fluid">
		<div class="row">
			<div class="light-font mobile-breadcumb d-none">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="{{url('/')}}">Home</a></li>
					<li class="breadcrumb-item"><a class="white-text" href="{{url('shop')}}">Shop</a></li>
					<li class="breadcrumb-item">{{$product->title}}</li>
				</ol>
			</div>
			<div class="col-6 img-sec">
				<div class="mobile-img-slider">
					<div class="owl-carousel" id="product-image">
						@if($product->product_images)
						@foreach($product->product_images as $key=> $productImage)
						<div class="item mb-3">
							<a href="{{asset('uploads/products/' .$productImage->image)}}" data-fancybox="gallery">
							<img src="{{asset('uploads/products/' .$productImage->image)}}" alt="Image Gallery">
							</a>
						</div>
						@endforeach
						@endif
					</div>
				</div>
			</div>
			<div class="col-6 content">
				<div class="product-cont">
					<div class="light-font desk-breadcumb">
						<ol class="breadcrumb primary-color mb-0">
							<li class="breadcrumb-item"><a class="white-text" href="{{url('/')}}">Home</a></li>
							<li class="breadcrumb-item"><a class="white-text" href="{{url('shop')}}">Shop</a></li>
							<li class="breadcrumb-item">{{$product->title}}</li>
						</ol>
					</div>
					<hr>
					<h2>{{$product->title}}</h2>
					<div class="reviews">
						<i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> 
						<i class="fa-solid fa-star-half-stroke"></i> 
						<p> (  Based on {{ ($product->product_ratings_count > 1) ? $product->product_ratings_count. ' Reviews' : $product->product_ratings_count. ' Reviews'}})</p>					</div>
					<p class="price"> Store Price: ${{$product->price}}</p>
					<span><del> Compare Price: ${{$product->compare_price}} </del></span>
					<br>
					
					<div class="imp-spec">
						<div class="made">
							<!-- {{$product->stone_id}} -->
							
						<div class="btns">
							<a href="javascript:void(0)" onclick="addToWishlist({{ $product->id }})" class="c-w-btn"><i class="fa-regular fa-heart"></i> Add to Wishlist</a>
							<a href="javascript:void(0)" onclick="addToCart({{ $product->id }})" class="c-w-btn"><i class="fa-solid fa-cart-plus"></i> Add to Cart</a>
						</div>
						
						<div class="accordion" id="accordionExample">
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
									Description
									</button>
								</h2>
								<div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
									<div class="accordion-body">
										{!! $product->description !!}
									</div>
								</div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
									Specification
									</button>
								</h2>
								<div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
									<div class="accordion-body">
										{!! $product->material !!}
									</div>
								</div>
							</div>
							<div class="accordion-item">
								<h2 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
									Return Policies
									</button>
								</h2>
								<div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
									<div class="accordion-body">
										<p>If you change your mind with your purchase with us (we hope you would not), you can cancel it with a single request if the product has not left our dispatch center. If it has, write to us at support@scarters.com to apply for a 15-day free return.
											All above terms are not applicable to Gift Cards and The Outlet section items. Please note that items present in and/or purchased from The Outlet section are NON-RETURNABLE.
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="btns d-none">
						<a href="javascript:void(0)" onclick="addToWishlist({{ $product->id }})" class="c-w-btn"><i class="fa-regular fa-heart"></i> Add to Wishlist</a>
						<a href="javascript:void(0)" onclick="addToCart({{ $product->id }})" class="c-w-btn"><i class="fa-solid fa-cart-plus"></i> Add to Cart</a>
					</div>
				</div>
			</div>
		</div>
		<div class="row mt-5">
			<div class="col-7 d-none">
				<div class="specification">
					<ul class="nav nav-tabs" id="myTab" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab" aria-controls="description" aria-selected="true">Description</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab" aria-controls="shipping" aria-selected="false">Specifications</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">Return & Cancellation</button>
						</li>
					</ul>
					<div class="tab-content" id="myTabContent">
						<div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
							<p>  {!! $product->description !!}</p>
						</div>
						<div class="tab-pane fade" id="shipping" role="tabpanel" aria-labelledby="shipping-tab">
							<p> {!! $product->material !!} </p>
						</div>
						<div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
							<p>If you change your mind with your purchase with us (we hope you would not), you can cancel it with a single request if the product has not left our dispatch center. If it has, write to us at support@scarters.com to apply for a 15-day free return.
								All above terms are not applicable to Gift Cards and The Outlet section items. Please note that items present in and/or purchased from The Outlet section are NON-RETURNABLE.
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-5 charge d-none">
				<img src="https://seetara.in/cdn/shop/files/amethyst-feng-shui-healing-crystal-tree-or-300-beads-or-for-protection-and-concentration-seetara-4.png?v=1711633223&width=823" alt="">
			</div>
		</div>
	</div>
</section>
<section class="common-banner d-none">
	<img src="{{asset('front-assets/images/product.jpg')}}" alt="">
</section>
<!-- customer reviews section -->
<section class="customer-reviews d-none">
	<div class="container">
		<h2>Customer Reviews </h2>
		<hr>
		<div class="row rev-row">
			<div class="col-6 based">
			<p> (  Based on {{ ($product->product_ratings_count > 1) ? $product->product_ratings_count. ' Reviews' : $product->product_ratings_count. ' Reviews'}})</p>				<span><i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> 
				<i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star-half-stroke"></i></span>
			</div>
			<div class="col-6 leave-btn">
				
				<!-- Modal -->
				
			</div>
		</div>
		<hr>

		<div class="row">

		<div class="col-6">

		@if($product->product_ratings->isNotEmpty())
		@foreach($product->product_ratings as $ratings)
		
		@php
		  $ratingPer = ($ratings->ratings*100)/5;
	    @endphp  
		<div class="user-reviews">
			<div class="person">
				<div class="img-name">
					<img src="https://royallstays.com/uploads/testimonials/655b50592dc85.jpg" alt="">
					<div class="name">
						<h5>{{$ratings->username}}</h5>

						@if($ratings->rating == '5')
						<span><i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> 
						<i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> ({{$ratings->rating}} Rating) </span>
						@elseif($ratings->rating == '4')
						<span><i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> 
						<i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-regular fa-star"></i>  ({{$ratings->rating}} Rating)</span>
						@elseif($ratings->rating == '3')
						<span><i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> 
						<i class="fa-regular fa-star"></i> <i class="fa-regular fa-star"></i> <i class="fa-regular fa-star"></i>  ({{$ratings->rating}} Rating)</span>
						@elseif($ratings->rating == '2')
						<span><i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> 
						<i class="fa-regular fa-star"></i> <i class="fa-regular fa-star"></i> <i class="fa-regular fa-star"></i> ({{$ratings->rating}} Rating)</span>
						@else($ratings->rating == '1')
						<span><i class="fa-regular fa-star"></i> <i class="fa-regular fa-star"></i> <i class="fa-regular fa-star"></i>
						<i class="fa-regular fa-star"></i> <i class="fa-regular fa-star"></i> ({{$ratings->rating}} Ratings)
					</span>
						@endif

						
						
						<span>{{ \Carbon\Carbon::parse($ratings->created_at)->format('d M , Y') }}</span>
					</div>
				</div>
			</div>
			<h6>{{$ratings->subject}}</h6>
			<p>{{$ratings->comment}}</p>
		</div>
		<hr>
		@endforeach
		@endif
		</div>


		<div class="col-6">
			<div class="form-sec">
				<h3>Write  Feedback About Product</h3>
			<form action="" name="productRatingForm" id="productRatingForm">
									<div class="col-12 filed">
										<input  type="text" placeholder="Enter Your Name" name="name" id="name">
										<p></p>
									</div>
									<div class="col-12 filed">
										<input  type="email" placeholder="Enter Your Email" name="email" id="email">
										<p></p>
									</div>
									<div class="col-12 filed">
										<input type="text" name="subject" id="subject" placeholder="Subject">
										<p></p>
									</div>
									<div class="col-12 filed">
										<textarea rows="3" name="comment" id="comment" placeholder="Write your feedback"></textarea>
										<p></p>
									</div>
									<div class="row form-file">
									<div class="col-6 filed">
										<label for="">Select Your Rating</label>
										<div class="rating mt-4 mb-4">
											<input id="rating-5" type="radio" name="rating" value="5"/><label for="rating-5"><i class="fas fa-3x fa-star"></i></label>
											<input id="rating-4" type="radio" name="rating" value="4"  /><label for="rating-4"><i class="fas fa-3x fa-star"></i></label>
											<input id="rating-3" type="radio" name="rating" value="3"/><label for="rating-3"><i class="fas fa-3x fa-star"></i></label>
											<input id="rating-2" type="radio" name="rating" value="2"/><label for="rating-2"><i class="fas fa-3x fa-star"></i></label>
											<input id="rating-1" type="radio" name="rating" value="1"/><label for="rating-1"><i class="fas fa-3x fa-star"></i></label>
											<p class="product-rating-error"></p>
										</div>
										<!-- <select name="" id="">
											<option value="">Select Your Rating</option>
											<option value=""> 1 Star</option>
											<option value=""> 2 Star</option>
											<option value=""> 3 Star</option>
											<option value=""> 4 Star</option>
											<option value=""> 5 Star</option>
											</select> -->
									</div>
									<div class="col-6 filed">
										<label for="">Uplod Your Image</label>
										<input type="file" name="image" id="image" class="image">
									</div>
                                  </div>
									<div class="col-12">
										<button type="submit"> Submit</button>
									</div>
								</form>
			</div>
		</div>
		</div>

		
	</div>
</section>
<section class="section-7 pt-6 mb-3 d-none">
	<div class="container">
		<div class="row ">
			<div class="col-md-5">
				<div id="product-carousel" class="carousel slide" data-bs-ride="carousel">
					<div class="carousel-inner bg-light">
						@if($product->product_images)
						@foreach($product->product_images as $key=> $productImage)
						<div class="carousel-item {{($key == 0) ? 'active' : ''}}">
							<img class="w-100 h-100" src="{{asset('uploads/products/' .$productImage->image)}}" alt="Image">
						</div>
						@endforeach
						@endif
					</div>
					<a class="carousel-control-prev" href="#product-carousel" data-bs-slide="prev">
					<i class="fa fa-2x fa-angle-left text-dark"></i>
					</a>
					<a class="carousel-control-next" href="#product-carousel" data-bs-slide="next">
					<i class="fa fa-2x fa-angle-right text-dark"></i>
					</a>
				</div>
			</div>
			<div class="col-md-7">
				<div class="bg-light right">
					<h1>{{$product->title}}</h1>
					<div class="d-flex mb-3">
						<div class="text-primary mr-2">
							<small class="fas fa-star"></small>
							<small class="fas fa-star"></small>
							<small class="fas fa-star"></small>
							<small class="fas fa-star-half-alt"></small>
							<small class="far fa-star"></small>
						</div>
						<small class="pt-1">(99 Reviews)</small>
					</div>
					<h2 class="price text-secondary"><del>{{$product->compare_price}}</del></h2>
					<h2 class="price ">{{$product->price}}</h2>
					{!! $product->description !!}
					<a href="javascript:void(0)" onclick="addToCart({{ $product->id }})" class="btn btn-dark"><i class="fas fa-shopping-cart"></i> &nbsp;ADD TO CART</a>
				</div>
			</div>
			<div class="col-md-12 mt-5">
				<div class="bg-light">
					<ul class="nav nav-tabs" id="myTab" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab" aria-controls="description" aria-selected="true">Description</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab" aria-controls="shipping" aria-selected="false">Shipping & Returns</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">Reviews</button>
						</li>
					</ul>
					<div class="tab-content" id="myTabContent">
						<div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
							<p>  {!! $product->description !!}</p>
						</div>
						<div class="tab-pane fade" id="shipping" role="tabpanel" aria-labelledby="shipping-tab">
							<p> {!! $product->material !!} </p>
						</div>
						<div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- product listing -->



<!-- owl carousal feature-property -->
<section class="feature-prop">
	<div class="container-fluid">
		<div class="feature-heading">
			<h2>Also Consider</h2>
			<p>
				Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia,consectetur adipisicing elit. Mollitia, nulla!
			</p>
		</div>
		<div class="owl-carousel owl-theme" id="slider">
		@if(!empty($relatedProducts))    
		@foreach($relatedProducts as $relProduct) 
			<div class="item">
				<div class="card">
					<div class="card-header">
                    <a href="{{route('front.product', $relProduct->slug)}}" class="product-img">
						@php
						$productImage = $relProduct->product_images->first();
						@endphp
						@if(!empty($productImage->image))
						<img src="{{asset('uploads/products/'.$productImage->image)}}" >
						@else
						<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
						@endif
						</a>
					</div>
					<div class="card-body">
						<div class="card-content">
							<div class="card-title">
								<h3><a href="{{route('front.product', $relProduct->slug)}}">{{$relProduct->title}}</a> </h3>
								<p>By {{$relProduct->developer}}</p>
								<p>{{$relProduct->location}}</p>
							</div>
							<div class="card-text">
								<p>{{$relProduct->barcode}}</p>
								<p>{{$relProduct->color}}</p>
							</div>
							<hr>
							<div class="card-price">
								<p>Starting at ₹ {{$relProduct->offer}}</p>
								<div class="btn-contact">
									<a href="{{route('front.product', $relProduct->slug)}}">Details</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
        @endforeach
        @endif    
			
		</div>
	</div>
</section>



<section class="product-listing d-none">
	<div class="container">
	<div class="head">
			<h2> Also Consider</h2>
			<div class="sec-line">
				<span class="sec-line1"></span>
				<span class="sec-line2"></span>
			</div>
		</div>
		<div class="row">
		@if(!empty($relatedProducts))    
		@foreach($relatedProducts as $relProduct) 
			<div class="col-3">
				<div class="product-card">
					<div class="p-img">
					<a href="{{route('front.product', $relProduct->slug)}}" class="product-img">
           				@php
						$productImage = $relProduct->product_images->first();
						@endphp 
						@if(!empty($productImage->image))
						<img src="{{asset('uploads/products/'.$productImage->image)}}">
						@else
						<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
						@endif 
						</a> 	
						<a  onclick="addToWishlist({{ $product->id }})" class="wishlist" href="javascript:void(0)"><i class="fa-regular fa-heart"></i></a>
						<a href="javascript:void(0)" onclick="addToCart({{ $product->id }})" class="offer"><i class="fa-solid fa-cart-plus"></i></a>
						<div class="buy">
							<a href="{{route('front.product', $relProduct->slug)}}" class="button"><span>Buy Now</span></a>
						</div>
					</div>
					<div class="price">

						<h6>{{$relProduct->title}}</h6>
						<p>$ {{$relProduct->price}} <del>{{$relProduct->compare_price}}</del></p>
					</div>
				</div>
			</div>
			@endforeach
			@endif
		</div>
	</div>
</section>



<!-- about delivery section -->
<section class="about-order d-none">
	<div class="container-fluid">
		<div class="row">
			<div class="col-3">
				<div class="abt-delivery">
					<div class="del-img">
						<img src="{{asset('front-assets/images/same-delivery.png')}}" alt="">
					</div>
					<div class="del-cont">
						<h6>SAME DAY DELIVERY</h6>
						<p>Your Order Today, at Your Doorstep Today!</p>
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
						<p>Support Around the Clock, Here for You 24/7!</p>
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
						<p>Shop with Confidence: 100% Secured Checkout!</p>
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
						<p>Shop Worry-Free: 30-Day Free Returns!</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>	
@endsection
@section('customJs')
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
<script>
	function addToCart(id){
	    $.ajax({
	        url: '{{route("front.addToCart")}}',
	        type: 'post',
	        data: {id:id},
	        datatype: 'json',
	
	        success: function(response){
	
	            if(response.status == true){
	                window.location.href= "{{route("front.cart")}}";
	            }else{
	                alert(response.message); 
	            }
	        }
	    });
	}
	
	
	$('[data-fancybox="gallery"]').fancybox({
	  buttons: [
	    "slideShow",
	    "thumbs",
	    "zoom",
	    "fullScreen",
	    "share",
	    "close"
	  ],
	  loop: true,
	  protect: true
	});
	
	// related product slider 
	$( '#related-product-slider' ).owlCarousel({
	   items: 4,
	   dots: false,
	loop: true,
	nav: true,
	margin: 15,
	   mouseDrag: true,
	   responsiveClass: true,
	   responsive: {
	       0:{
	         items: 1,
		  stagePadding: 50,
	       },
	       480:{
	         items: 1,
		  stagePadding: 50,
	       },
	       769:{
	         items: 4
	       }
	   }
	});
	
</script>
<script src="{{asset('front-assets/js/product.js')}}"></script>
<script>
	$(document).ready(function(){
		$('#chakra').click(function(){
			$('.chakra-modal').css("display", "flex");
		});
		$('#close').click(function(){
			$('.chakra-modal').css("display", "none");
		});
		$('.chakra-modal').click(function(){
			$('.chakra-modal').css("display", "none");
		});
	});
	
	
	// product image slider in mobile
	
	$('#product-image').owlCarousel({
	   loop: true,
	   dots: false,
	   nav: false,
    navText: [
        '<i class="fa fa-angle-left" aria-hidden="true"></i>',
        '<i class="fa fa-angle-right" aria-hidden="true"></i>'
    ],
	margin: 10,
	stagePadding: 30,
	   nav: false,
	   items: 1,
	})
	
	
	
	$("#productRatingForm").submit(function(event){
	   event.preventDefault();
	
	   $.ajax({
	       url : '{{route("front.saveRating", $product->id)}}',
	       type: 'post',
	       data: $(this).serializeArray(),
	       dataType: 'json',
	       success: function(response){
	
	
			if (response["status"] == true){
					window.location.href="{{route('front.product', $product->slug)}}";
	
					$("#name").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
					$("#email").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
					$("#comment").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
	
	
	  			}else{
					var errors = response['errors'];
	
					if (errors['email']){
	  
						$("#name").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['name']);
						
						}else{
						$("name").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
						}
					if (errors['email']){
	  
	  				$("#email").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['email']);
	  
	  			}else{
	  				$("email").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
	  			}
				  if (errors['comment']){
					
					$("#comment").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['comment']);
					
					}else{
					$("comment").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
					}

					if (errors.rating){
					
					$(".product-rating-error").html(errors.rating);
					
					}else{
					$(".product-rating-error").html('');
					}
	  			}
	
	       }
	
	
	   });
	
	});
</script>
@endsection