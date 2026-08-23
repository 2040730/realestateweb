@extends('front.layouts.app')
@section('title')
<title>T and T Reality</title>
@endsection
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.0/animate.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick-theme.min.css">
<link rel="stylesheet" href="{{asset('front-assets/css/home.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/home-responsive.css')}}">
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
@endsection
@section('content')
<!-- loader -->
<section class="video-banner">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12 video-sec">
				<a href="{{route('front.contact-us')}}">
				<video autoplay loop muted playsinline loop="" muted="" autoplay=""     playsinline="" id="mob" class="mob__video">

				<source  src="{{asset('front-assets/images/videoplayback.webm')}}" type="video/mp4">
				</video> </a>

				<video autoplay loop muted playsinline class="video-background d-none ">
					<source src="{{asset('front-assets/images/videoplayback.webm')}}"  type="video/mp4">
				</video>
				 <!-- <div class="video-cont">
					<div class="container">
					 <h1 class="text-blob">Mausir International</h1>
					   <p>The matter of trust</p>
					   </div>
					   <div class="scroll">
					 <a href="#abt">
					   <div class="chevron"></div>
					 <div class="chevron"></div>
					 <div class="chevron"></div>
					    <span class="text">Scroll down</span>
					 </a>
					</div>
					</div>-->
			</div>
		</div>
	</div>
</section>
<!-- counter-section -->
<section class="counter-sec">
	<div class="container">
		<div class="row main-counter">
			<div class="col-3">
				<div class="count">
					<div class="counter-cont">
						<p class="counter">30</p>
						<span>+</span>
					</div>
					<p class="counter-text">Total Location</p>
				</div>
			</div>
			<div class="col-3">
				<div class="count">
					<div class="counter-cont">
						<p class="counter">10</p>
						<span>+</span>
					</div>
					<p class="counter-text">Total Developer</p>
				</div>
			</div>
			<div class="col-3">
				<div class="count">
					<div class="counter-cont">
						<p class="counter">50</p>
						<span>+</span>
					</div>
					<p class="counter-text">Total Projects</p>
				</div>
			</div>
			<div class="col-3">
				<div class="count">
					<div class="counter-cont">
						<p class="counter">50</p>
						<span>+</span>
					</div>
					<p class="counter-text">Total Customer</p>
				</div>
			</div>
		</div>
	<div>
</section>
<!-- header sec end -->
<section class="home-about">
	<div class="container">
		<div class="row home-about-cont">
			<div class="col-6">
				<div class="home-abt-img">
					<img src="{{asset('front-assets/images/about-img.webp')}}" alt="">
				</div>
			</div>
			<div class="col-6">
				<div class="home-abt-cont">
					<h1>We have 17+ years
						<br>
						of Experience
					</h1>
					<p>T and T Realty Services Private Limited is a leading consultancy company incorporated in 2014
						to drive Social and Economic Growth through REAL ESTATE by safeguarding the Future and
						creating a Brighter World for Customers, Partners, Communities, and the Environment.
					</p>
					<button class="abt-btn">
					<a href="{{route('front.about')}}">More About Us</a>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- owl carousal feature-property -->
<section class="feature-prop">
	<div class="container-fluid">
		<div class="feature-heading">
			<h2>Featured Property</h2>
			<p>
				Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia,consectetur adipisicing elit. Mollitia, nulla!
			</p>
		</div>
		<div class="owl-carousel owl-theme" id="slider">
			@if ($Products->isNotEmpty())
			@foreach ($Products as $product)
			<div class="item">
				<div class="card">
					<div class="card-header">
						<a href="{{route('front.product', $product->slug)}}" class="product-img">
						@php
						$productImage = $product->product_images->first();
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
							 <a href="{{route('front.product', $product->slug)}}" >
								<h3>{{$product->title}}</h3>
                             </a>
								<p>By {{$product->developer}}</p>
								<p>{{$product->location}}</p>
							</div>
							<div class="card-text">
								<p>{{$product->barcode}}</p>
								<p>{{$product->color}}</p>
							</div>
							<hr>
							<div class="card-price">
								<p>Starting at ₹ {{$product->offer}}</p>
								<div class="btn-contact">
									<span class="contact-pop" >Contact</span>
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

<!-- Our Projects -->
<section class="prop-sec">
	<div class="container">
		<div class="row category-cont">
			<h2>Our Properties</h2>
			@if(getCategories()->isNotEmpty())
			@foreach(getCategories() as $category)
			<div class="col-6">
				<div class="prop-card">
					<div class="prop-img">
						@if ($category->image !="")
						<img src="{{asset('uploads/category/' .$category->image)}}" alt="" class="img-fluid">
						@endif
						<div class="start-price">
							<p>Starting Price : 40,99,999</p>
						</div>
					</div>
					<div class="prop-cont">
						<h3> <a href="{{route('front.shop', [$category->slug])}}"> {{$category->name}} </a></h3>
						<div class="prop-text">
							<p>Prime Commercial Spaces Available! Boost Your Business in High-Traffic Locations. Ideal Spaces Tailored for Your Success. Explore Now!
							</p>
						</div>
						<button class="prop-btn">
						<a href="{{route('front.shop', [$category->slug])}}">All Projects</a>
						</button>
					</div>
				</div>
			</div>
			@endforeach
			@endif
		</div>
	</div>
</section>
<!-- cta-section -->
<section class="cta-sec" id="cta-section">
	<div class="container-fluid">
		<div class="row">
			<div class="col-8 cta-col">
				<div class="cta-cont" >
					<div class="cta-head">
						<h2>Get Your Dream Home</h2>
						<p>Discover your dream home in vibrant Gurgaon. Luxury residences, prime locations, and unbeatable amenities. Your perfect abode awaits!
						</p>
					</div>
					<a href="{{route('front.contact-us')}}" class="cta-btn">
					SCHEDULE A CALL
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- All developer section -->
<section class="developer-sec ">
	<div class="container-fluid">
		<div class="wrapper">
			<!-- <div class="feature-heading">
				<h2>Our Developer</h2>
				<p>Laborum accusantium libero commodi id officiis itaque ess.
				  
				</p>
				</div> -->
			<div id="developer" class="owl-carousel owl-theme">
				<div class="item">
					<img src="{{asset('front-assets/images/m3m.png')}}">
				</div>
				<div class="item">
					<img src="{{asset('front-assets/images/godrej.png')}}">
				</div>
				<div class="item">
					<img src="{{asset('front-assets/images/m3m.png')}}">
				</div>
				<div class="item">
					<img src="{{asset('front-assets/images/godrej.png')}}">
				</div>
				<div class="item">
					<img src="{{asset('front-assets/images/krisumi-logo.png')}}">
				</div>
				<div class="item">
					<img src="{{asset('front-assets/images/m3m.png')}}">
				</div>
			</div>
		</div>
	</div>
</section>


<!-- service section -->
<section class="service-sec">
	<div class="container">
		<div class="row">
			<div class="col-8">
				<div class="service-text">
					<h5>T & T REALTY</h5>
					<h3>Why <span>Choose</span> Us</h3>
					<p>Welcome to the best five-star deluxe hotel in New York in elementum Donec in quis the
						nisquam
						nestibulum,Lorem ipsum dolor sit amet consectetur adipisicing elitbalsnl sankanda.
					</p>
				</div>
			</div>
			<div class="col-4">
				<div class="service-col">
					<div class="service-cont">
						<h4>Real Estate Consulting</h4>
						<p>Those days are now passé when purchasing a home used to be a very arduous task and buyers
							had to run from pillar to post to get everything in place.
						</p>
					</div>
					<div class="service-img">
						<img src="{{asset('front-assets/images/real-estate.jpg')}}" alt="">
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-4">
				<div class="service-col">
					<div class="service-cont">
						<h4>Legal Consultation</h4>
						<p> Those days are now passé when purchasing a home used to be a very arduous task and buyers had to run from pillar to post to get everything in place.
						</p>
					</div>
					<div class="service-img">
						<img src="{{asset('front-assets/images/ligal.jpg')}}" alt="">
					</div>
				</div>
			</div>
			<div class="col-4">
				<div class="service-col">
					<div class="service-cont">
						<h4>After sales assistance
						</h4>
						<p>Those days are now passé when purchasing a home used to be a very arduous task and buyers had to run from pillar to post to get everything in place.
						</p>
					</div>
					<div class="service-img">
						<img src="{{asset('front-assets/images/after-sales.jpg')}}" alt="">
					</div>
				</div>
			</div>
			<div class="col-4">
				<div class="service-col">
					<div class="service-cont">
						<h4>Vastu Consultation</h4>
						<p>Those days are now passé when purchasing a home used to be a very arduous task and buyers had to run from pillar to post to get everything in place.
						</p>
					</div>
					<div class="service-img">
						<img src="{{asset('front-assets/images/vastu.webp')}}" alt="">
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Testimonial Section -->
<section class="testimonial">
	<div class="overlay"></div>
	<div class="container">
		<div class="head d-none" data-aos="zoom-in">
			<h2>Our testimonials</h2>
		</div>
		<div class="testy">
			<div class="row owl-carousel owl-theme owl-loaded" id="test-slider1">
				<div class="owl-stage-outer">
					<div class="owl-stage">
						<div class="owl-item">
							<div class="item">
								<div class="test-card">
									<div class="top-text">
										<div class="user-icon">
											<img src="https://thekarmapledge.com/front-assets/images/testimonial-1.webp" class="img-fluid" alt="User">
										</div>
									</div>
									<div class="cont-sec">
										<div class="icon">
											<img src="{{asset('front-assets/images/Dushyant.webp')}}"  class="img-fluid" alt="User">
										</div>
										<div class="para">
											<p>We work on Trust and Excellence since it's not just about a house for us , it's about a Place where your dreams come home.</p>
										</div>
										<h3>Mr. Dushyant</h3>
										<p>Invester</p>
										<div class="rating">
											<span class="rating-count">
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="owl-item">
							<div class="item">
								<div class="test-card">
									<div class="top-text">
										<div class="user-icon">
											<img src="https://thekarmapledge.com/front-assets/images/testimonial-1.webp" class="img-fluid" alt="User">
										</div>
									</div>
									<div class="cont-sec">
										<div class="icon">
											<img src="{{asset('front-assets/images/dr.rahul.webp')}}"  class="img-fluid" alt="User">
										</div>
										<div class="para">
											<p>Buying A Property, isn't seamless, isn't cheap, isn't easy, but when
                                                    it's through T&amp;T advisors, it's with full of Temptation &amp; Trust,
                                                    as they take you to a whole new experience of buying
                                                    properties with a hassle free, experience!"
                                                    </p>
										</div>
										<h3>Dr. Rahul kakkar</h3>
										<p> Villa Namaste on 05-February-2024</p>
										<div class="rating">
											<span class="rating-count">
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="owl-item" >
							<div class="item">
								<div class="test-card">
									<div class="top-text">
										<div class="user-icon">
											<img src="https://thekarmapledge.com/front-assets/images/testimonial-1.webp" class="img-fluid" alt="User">
										</div>
									</div>
									<div class="cont-sec">
										<div class="icon">
											<img src="{{asset('front-assets/images/dhillon.webp')}}"  class="img-fluid" alt="User">
										</div>
										<div class="para">
											<p>I am so grateful of the services by T and T Realty. Everyone was always approachable, 
                                                putting real estate jargon with so much ease into a manner that I could understand and digest. 
                                                Which was very important to us. 
                                                These guys were a great source for an amazing investment.
                                                Thank you
                                                </p>
										</div>
										<h3>Mr. G.S Dhillon</h3>
										<p> Villa Azule on 22-June-2022</p>
										<div class="rating">
											<span class="rating-count">
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="owl-item">
							<div class="item">
								<div class="test-card">
									<div class="top-text">
										<div class="user-icon">
											<img src="https://thekarmapledge.com/front-assets/images/testimonial-1.webp" class="img-fluid" alt="User">
										</div>
									</div>
									<div class="cont-sec">
										<div class="icon">
											<img src="{{asset('front-assets/images/ramandeep.webp')}}"  class="img-fluid" alt="User">
										</div>
										<div class="para">
											<p>Thank you so much T and T Realty for providing the service throughout the process. You guys made it so amazing and easy for me.
											I would definitely recommend you.</p>
										</div>
										<h3>Mr. Ramandeep Singh</h3>
										<p> Villa Tranquility on 16-May-2022</p>
										<div class="rating">
											<span class="rating-count">
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="owl-item">
							<div class="item">
								<div class="test-card">
									<div class="top-text">
										<div class="user-icon">
											<img src="https://thekarmapledge.com/front-assets/images/testimonial-1.webp" class="img-fluid" alt="User">
										</div>
									</div>
									<div class="cont-sec">
										<div class="icon">
											<img src="{{asset('front-assets/images/gurpreet.webp')}}" class="img-fluid" alt="User">
										</div>
										<div class="para">
											<p>I was looking for an apartment and I looked for quite a number of properties and many builders but were not
                                                satisfied either with the quality of the apartments, location or the price I was offered. Then I came in touch with 
                                                T and T Realty, they understood my requirement and delivered me my dream home at the best location at the most 
                                                appropriate price possible. I really appriciate their expertise and efforts.
                                                </p>
										</div>
										<h3>Mr. Praveen Jakhar</h3>
										<p> Resident of IREO Victory Valley</p>
										<div class="rating">
											<span class="rating-count">
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											<i class="fa-solid fa-star checked"></i>
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					
					</div>
				</div>
				<div class="owl-controls">
					<div class="owl-nav">
						<div class="owl-prev" style="display: none;"><i class="fa fa-angle-left"></i></div>
						<div class="owl-next" style="display: none;"><i class="fa fa-angle-right"></i></div>
					</div>
					<div class="owl-dots" style="">
						<div class="owl-dot active"><span></span></div>
						<div class="owl-dot"><span></span></div>
						<div class="owl-dot"><span></span></div>
						<div class="owl-dot"><span></span></div>
						<div class="owl-dot"><span></span></div>
						<div class="owl-dot"><span></span></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- newsletter section -->
<section class="newsletter-sec">
	<div class="container">
		<div class="row">
			<div class="col-6">
				<div class="newsletter-cont">
					<div class="newsletter-icon">
						<i class="fa-regular fa-envelope"></i>
					</div>
					<div class="newsletter-text">
						<h4>Join our weekly Newsletter</h4>
					</div>
				</div>
			</div>
			<div class="col-6">
				<form action="" method="post" name="#newsletterForm" id="#newsletterForm">
					<input required class="sub-email" name="email" id="email1"  type="email" placeholder="Enter your email">
					<button class="sub" type="submit">Subscribe</button>
				</form>
			</div>
		</div>
	</div>
</section>
<!--End Testimonial Section -->
<!-- products section -->
<section class="section-4 d-none">
	<div class="container">
		<div class="section-title">
			<h2>Featured Products</h2>
		</div>
		<div class="row pb-3">
			@if ($Products->isNotEmpty())
			@foreach ($Products as $product)
			<div class="col-md-3">
				<div class="card product-card">
					<div class="product-image position-relative">
						<a href="{{route('front.product', $product->slug)}}" class="product-img">
						@php
						$productImage = $product->product_images->first();
						@endphp
						@if(!empty($productImage->image))
						<img src="{{asset('uploads/products/'.$productImage->image)}}" class="img-thumbnail" width="100%" style="height:270px !important; object-fit:cover;">
						@else
						<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
						@endif
						</a>
						<a onclick="addToWishlist({{ $product->id }})" class="whishlist" href="javascript:void(0)"><i class="far fa-heart"></i></a>  
						<div class="product-action">
							<a class="btn btn-dark" href="javascript:void(0)" onclick="addToCart({{ $product->id }})">
							<i class="fa fa-shopping-cart"></i> Add To Cart
							</a>                            
						</div>
					</div>
					<div class="card-body text-center mt-3">
						<a class="h6 link" href="product.php">{{$product->title}}</a>
						<div class="price mt-2">
							<span class="h5"><strong>$ {{$product->price}}</strong></span>
							@if($product->compare_price > 0) 
							<span class="h6 text-underline"><del>$ {{$product->compare_price}}</del></span>
							@endif
						</div>
					</div>
				</div>
			</div>
			@endforeach
			@endif           
		</div>
	</div>
</section>
<!-- categories -->
<section class="section-3 pt-5 d-none">
	<div class="container">
		<div class="section-title">
			<h2>Categories</h2>
		</div>
		<div class="row pb-3">
			@if(getCategories()->isNotEmpty())
			@foreach(getCategories() as $category)
			<div class="col-lg-3">
				<div class="cat-card">
					<div class="left">
						@if ($category->image !="")
						<img src="{{asset('uploads/category/' .$category->image)}}" alt="" style="height:120px; width:100%; object-fit:cover;" class="img-fluid">
						@endif
					</div>
					<div class="right">
						<div class="cat-data">
							<h2>{{$category->name}}</h2>
							<p>100 Products</p>
						</div>
					</div>
				</div>
			</div>
			@endforeach
			@endif
		</div>
	</div>
</section>
<section class="section-4 pt-5 d-none">
	<div class="container">
		<div class="section-title">
			<h2>Best Seller</h2>
		</div>
		<div class="row pb-3">
			<div class="row pb-3">
				@if ($featuredProducts->isNotEmpty())
				@foreach ($featuredProducts as $product)
				<div class="col-md-3">
					<div class="card product-card">
						<div class="product-image position-relative">
							<a href="{{route('front.product', $product->slug)}}" class="product-img">
							@php
							$productImage = $product->product_images->first();
							@endphp
							@if(!empty($productImage->image))
							<img src="{{asset('uploads/products/'.$productImage->image)}}" class="img-thumbnail" width="100%" style="height:270px !important; object-fit:cover;">
							@else
							<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
							@endif                                        </a>
							<a class="whishlist" href="222"><i class="far fa-heart"></i></a>                            
							<div class="product-action">
								<a class="btn btn-dark" href="javascript:void(0)" onclick="addToCart({{ $product->id }})">
								<i class="fa fa-shopping-cart"></i> Add To Cart
								</a>                            
							</div>
						</div>
						<div class="card-body text-center mt-3">
							<a class="h6 link" href="product.php">{{$product->title}}</a>
							<div class="price mt-2">
								<span class="h5"><strong>$ {{$product->price}}</strong></span>
								@if($product->compare_price > 0)
								<span class="h6 text-underline"><del>$ {{$product->compare_price}}</del></span>
								@endif
							</div>
						</div>
					</div>
				</div>
				@endforeach
				@endif           
			</div>
		</div>
	</div>
</section>

<!-- contact us pop up -->

<section class="contact_us" id="cont-form">
	<div class="container">
		<div class="row">
			<span class="big-circle"></span>
			<img src="img/shape.png" class="square" alt="" />
			<div class="form">
				<div class="contact-info">
					<h3 class="title">Let's get in touch</h3>
					<p class="text">
						Lorem ipsum dolor sit amet consectetur adipisicing elit. Saepe
						dolorum adipisci recusandae praesentium dicta!
					</p>
					<div class="info">
						<div class="information">
							<i class="fas fa-map-marker-alt"></i> &nbsp &nbsp
							<p> T and T Realty Services Pvt. Ltd.
								Golf Course Road, Sector 42, Gurgaon,
							</p>
						</div>
						<div class="information">
							<i class="fas fa-envelope"></i> &nbsp &nbsp
							<p>lorem@ipsum.com</p>
						</div>
						<div class="information">
							<i class="fas fa-phone"></i>&nbsp&nbsp
							<p>123-456-789</p>
						</div>
					</div>
					<div class="social-media">
						<p>Connect with us :</p>
						<div class="social-icons">
							<a href="https://www.facebook.com/tntrealtyin/">
							<i class="fab fa-facebook-f"></i>
							</a>
							<a href="https://x.com/tntrealtyin">
							<i class="fab fa-twitter"></i>
							</a>
							<a href="https://www.instagram.com/tntrealtyin/">
							<i class="fab fa-instagram"></i>
							</a>
							<a href="https://www.linkedin.com/company/tntrealtyin/">
							<i class="fab fa-linkedin-in"></i>
							</a>
						</div>
					</div>
				</div>
				<div class="contact-form">
					<span class="circle one"></span>
					<span class="circle two"></span>
					<form method="post" name="contact-form" id="contact-form">
						<h3 class="title">Contact us</h3>
						<div class="input-container">
							<input required type="text" name="name" id="name" class="input" />
							<label for="">Username</label>
							<span>Username</span>
						</div>
						<div class="input-container">
							<input required type="email" name="email" id="email" class="input" />
							<label for="">Email</label>
							<span>Email</span>
						</div>
						<div class="input-container">
							<input required type="tel" name="phone" id="phone" class="input" />
							<label for="">Phone</label>
							<span>Phone</span>
						</div>
						<div class="input-container">
							<input required type="text" name="subject" id="subject" class="input" />
							<label for="">Property Type</label>
							<span>Property Type</span>
						</div>
						<div class="input-container textarea">
							<textarea required name="message" id="message" class="input"></textarea>
							<label for="">Message</label>
							<span>Message</span>
						</div>
						<button type="submit" class="btn">Send </button>
					</form>
				</div>
				<div id="close" class="close">
					<i class="fa-regular fa-circle-xmark"></i>
				</div>
			</div>
		</div>
	</div>
</section>

@endsection
@section('customJs')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/1.19.0/TweenMax.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js" integrity="sha512-cOH8ndwGgPo+K7pTvMrqYbmI8u8k6Sho3js0gOqVWTmQMlLIi6TbqGWRTpf1ga8ci9H3iPsvDLr4X7xwhC/+DQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/ScrollTrigger.min.js" integrity="sha512-AMl4wfwAmDM1lsQvVBBRHYENn1FR8cfOTpt8QVbb/P55mYOdahHD4LmHM1W55pNe3j/3od8ELzPf/8eNkkjISQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{asset('front-assets/js/home.js')}}"></script>
<script>
	
	//   testimonials slider
	$("#newsletterForm").submit(function(event){
	  	event.preventDefault();
	  	var element = $(this);
	  	$.ajax({
	  		url: '{{ route("front.email_store")}}',
	  		type: 'post',
	  		data: element.serializeArray(),
	  		dataType: 'json',
	  		success: function(response){
	  
	  			if (response["status"] == true){
					window.location.href="{{route('front.shop')}}";
	
					$("#email1").removeClass('is-invalid').siblings('h6').removeClass('invalid-feedback').html("");
	
	
	  			}else{
					var errors = response['errors'];
	  			if (errors['email']){
	  
	  				$("#email1").addClass('is-invalid').siblings('h6').addClass('invalid-feedback').html(errors['email']);
	  
	  			}else{
	  				$("email1").removeClass('is-invalid').siblings('h6').removeClass('invalid-feedback').html("");
	  			}
	  			}
	  
	  		}, error: function(jqXHR, exception){
	  			console.log("Something went wrong");
	  		} 
	  	})
	  });
	  
	// 	  about us slider
	
	 $("#about-carousel").slick({
	   speed: 3000,
		autoplay: true,
		autoplaySpeed: 0,
		cssEase: 'linear',
	   slidesToShow: 5,
	 	slidesToScroll: 1,
	   infinite: true,
	   swipeToSlide: true,
	centerMode: true,
	 centerPadding: "0px",
	   focusOnSelect: true,
	   responsive: [
	           {
	             breakpoint: 750,
	             settings: {
	               slidesToShow: 3,
	             }
	           },
	           {
	             breakpoint: 480,
	             settings: {
	               slidesToShow: 2,
	             }
	           }
	           ]
	});
	
	
</script>
<script>
	

	const inputs = document.querySelectorAll(".input");
	
	function focusFunc() {
	 let parent = this.parentNode;
	 parent.classList.add("focus");
	}
	
	function blurFunc() {
	 let parent = this.parentNode;
	 if (this.value == "") {
	   parent.classList.remove("focus");
	 }
	}
	
	inputs.forEach((input) => {
	 input.addEventListener("focus", focusFunc);
	 input.addEventListener("blur", blurFunc);
	});
	
	
	$(document).ready(function(){
    $('.btn-contact').click(function(){
        $('#cont-form').css("display", "block");
    });
    $('.close').click(function(){
        $('#cont-form').css("display", "none");
    });
   
 });

	
</script>
@endsection