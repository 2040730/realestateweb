<!DOCTYPE html>
<html class="no-js" lang="en_AU" >
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- <title>	</title> -->
		@yield('title')
		<link rel="stylesheet" type="text/css" href="{{asset('front-assets/css/slick.css')}}" />
		<link rel="stylesheet" type="text/css" href="{{asset('front-assets/css/slick-theme.css')}}"  />
		<link rel="stylesheet" type="text/css" href="{{asset('front-assets/css/video-js.css')}}" />
		<link rel="stylesheet" type="text/css" href="{{asset('front-assets/css/ion.rangeSlider.min.css')}}" />
		<link href="https://fonts.googleapis.com/css2?family=Sorts+Mill+Goudy:ital@0;1&display=swap" rel="stylesheet">
		<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet"> -->
		<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.css"> -->
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.1/assets/owl.theme.default.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.1/assets/owl.carousel.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;500&family=Raleway:ital,wght@0,400;0,600;0,800;1,200&family=Roboto+Condensed:wght@400;700&family=Roboto:wght@300;400;700;900&display=swap" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="  {{asset('front-assets/css/style.css')}}" />
		<link rel="stylesheet" type="text/css" href="  {{asset('front-assets/css/header-footer-banner.css')}}" />
		<link rel="stylesheet" type="text/css" href="  {{asset('front-assets/css/header-footer-banner-responsive.css')}}" />
		<!-- Fav Icon -->
		<link rel="icon" type="image/x-icon" href="{{asset('front-assets/images/tnt-logo.png')}}">
		<link rel="stylesheet" href="https://unpkg.com/aos@2.3.0/dist/aos.css">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		@yield('css')
	</head>
	<body >
		<!-- <div class="loader"></div> -->
		<!-- header section start -->
	<header class="header-sec" id="nav">
        <div class="container">

            <div class="row">
                <div class="col-2">
                    <div class="header-logo">
						<a href="{{route('front.home')}}">
                        <img src="{{asset('front-assets/images/tnt-logo.png')}}" alt="">
                       </a>               
                    </div>
                </div>
                <div class="col-8 navigate">
                    <div class="main-nav">

                        <div class="nav-items">

                            <ul class="nav">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="{{route('front.home')}}">HOME</a>
                                </li>

								<li class="nav-item dropdown">
                              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                   ABOUT US
                                 </a>
                               <ul class="dropdown-menu">
							   <li><a class="dropdown-item" href="{{route('front.about')}}"> About company</a></li>
							   <li><a class="dropdown-item" href="{{route('front.director')}}">Director's Messages</a></li>
                            </ul>
                             </li>

                                <li class="nav-item">
                                    <a class="nav-link " aria-current="page" href="{{route('front.shop')}}">PROPERTIES</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link " aria-current="page" href="{{route('front.blogs')}}">BLOGS</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link " aria-current="page" href="{{route('front.contact-us')}}">CONTACT US</a>
                                </li>

                            </ul>
                        </div>
                    </div>

                </div>
                <!-- <div class="col-7  nav-items">
                    <ul class="navigation">

                        <li><a href="">Home</a></li>
                        <li><a href="./about.html">About</a></li>
                        <li><a href="">service</a></li>
                        <li><a href="">Projects</a></li>
                        <li><a href="">Media</a></li>
                        <li><a href="">Contact</a></li>
                    </ul>
                </div> -->
                <div class="col-2 nav-btn">

                    <button class="head-btn">
						<a href="{{route('front.contact-us')}}">
                            Book Now
                        </a>
                    </button>

                </div>
            </div>

        </div>

    </header>
		<!-- header section starts -->
		<!-- mobile header design starts -->
		<header class="mobile d-none">
			<nav class="navbar bg-body-tertiary" aria-label="Light offcanvas navbar">
				<div class="container-fluid">
					<button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbarLight" aria-controls="offcanvasNavbarLight" aria-label="Toggle navigation">
					<i class="fa-solid fa-bars"></i>
					</button>
					<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbarLight" aria-labelledby="offcanvasNavbarLightLabel">
						<div class="offcanvas-header">
							<a href="{{route('front.home')}}">
							<img src="{{asset('front-assets/images/tnt-logo.png')}}" alt="">
							</a>
							<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
						</div>
						<div class="offcanvas-body">
							<ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
								<li class="nav-item">
									<a class="nav-link" aria-current="page" href="{{route('front.home')}}">Home</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="{{route('front.about')}}">About Us</a>
								</li>

								<li class="nav-item">
									<a class="nav-link" href="{{route('front.director')}}">Director's Message</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="{{route('front.shop')}}">Our Property</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="{{route('front.faqs')}}">FAQs</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="{{route('front.blogs')}}">Blogs</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="{{route('front.privacy-policy')}}">Privacy & Policy</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="{{route('front.contact-us')}}">Contact Us</a>
								</li>
								
							</ul>
						</div>
					</div>
					<a class="navbar-brand" href="{{route('front.home')}}"><img src="{{asset('front-assets/images/tnt-logo.png')}}"  class="logo" alt=""></a>
					
				</div>
			</nav>
		</header>
		<!-- mobile header design end  -->
		@yield('content')
		<!-- footer section start -->
		<!-- footer section -->
		<!-- footer section -->
		<footer class="footer-section">
			<div class="footer-sec-2">
				<div class="container">
					<div class="row">
						<div class="col-3">
							<div class="logo-sec">
								<img src="{{asset('front-assets/images/tnt-logo.png')}}" alt="" />
								<p>Aliquet eget sit amet tellus cras adipiscing enim eu turpis. Hac habitasse platea
									dictumst quisque.
								</p>
								<div class="footer-icons">
									<a href="https://www.facebook.com/tntrealtyin/">
									<i class="fa-brands fa-facebook-f"></i>
                                    </a>
									<a href="https://www.instagram.com/tntrealtyin/">
									<i class="fa-brands fa-instagram"></i>
									</a>
									<a href="https://x.com/tntrealtyin">
									<i class="fa-brands fa-x-twitter"></i>
									</a>
									<a href="https://www.linkedin.com/company/tntrealtyin/">
									<i class="fa-brands fa-linkedin-in"></i>
                                  </a>
								</div>
							</div>
						</div>
						<div class="col-3">
							
							<div class="info-sec">
							    <h4>Quick Links</h4>
								<ul class="navigate">
									<li><a href="{{route('front.about')}}">
										About Us
										</a>
									</li>
									<li><a href="{{route('front.shop')}}">
										Projects
										</a>
									</li>
									
									<li><a href="{{route('front.contact-us')}}">
										Contact Us
										</a>
									</li>
								</ul>
							</div>
						</div>
						<div class="col-3">
							
							<div class="info-sec">
							   <h4>Helpful Link</h4>
								<ul class="navigate">
									<li><a href="{{route('front.faqs')}}">
										FAQ
										</a>
									</li>
									<li> <a href="{{route('front.privacy-policy')}}">
										Privacy Policy
										</a>
									</li>
									<li> <a href="{{route('front.terms')}}">
									
										Terms & Conditions
										</a>
									</li>
								</ul>
							</div>
						</div>
						<div class="col-3">
							<div class="footer-contact">
								
								<div class="info-sec">
								 <h4>Contact Info</h4>
									<ul class="navigate">
										<li><a href=""> <i class="fa-solid fa-phone"></i> + 99 766 486 856</a>
										</li>
										<li><a href=""><i class="fa-solid fa-envelope-open-text"></i>www.tandtrealty.in</a></li>
										<li><a href="https://www.google.com/maps/place/T+and+T+Realty+Services+Pvt+Ltd/@28.4587923,77.097243,15z/data=!4m6!3m5!1s0x390d226ed52e5c5f:0xa18fe5d14c68b063!8m2!3d28.4587923!4d77.097243!16s%2Fg%2F11fy_fcnyb"><i class="fa-solid fa-location-dot"></i>TandTRealty Services.</a> </li>
									</ul>
								</div>
							</div>
						</div>
					
					</div>
				</div>
			</div>
			</div>
			<hr>
			<div class="footer-sec-4">
				<div class="container">
					<div class="row">
						<div class="col-6">
							<div class="footer-4-left">
								<p>©2024
									T&T Realty. All Rights Reserved.
								</p>

								
							</div>
                        </div>

					    <div class="col-6">

                            <div class="footer-4-left">
							   <p>Design And Developed By Ansh Bhatnagar</p>
                            </div>

                        </div>


						
					</div>
				</div>
			</div>
		</footer>
		<!-- Wishlist modal starts -->
		<div class="modal fade" id="wishlistModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Success</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						...
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					</div>
				</div>
			</div>
		</div>
		<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js"></script> -->
		<script src="https://unpkg.com/aos@2.3.0/dist/aos.js"></script>
		<script src="{{asset('front-assets/js/jquery-3.6.0.min.js')}} "></script>
		<script src="{{asset('front-assets/js/bootstrap.bundle.5.1.3.min.js')}}"></script>
		<script src="{{asset('front-assets/js/instantpages.5.1.0.min.js')}} "></script>
		<script src="{{asset('front-assets/js/lazyload.17.6.0.min.js')}}"></script>
		<script src="{{asset('front-assets/js/slick.min.js')}}"></script>
		<script src=" {{asset('front-assets/js/ion.rangeSlider.min.js')}}"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
		<script src=" {{asset('front-assets/js/custom.js')}}"></script>
		<script src=" {{asset('front-assets/js/main.js')}}"></script>
		<script>
			$.ajaxSetup({
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						}
			});
			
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
			
			function addToWishlist(id){
				$.ajax({
					url: '{{route("front.addToWishlist")}}',
					type: 'post',
					data: {id:id},
					datatype: 'json',
			
					success: function(response){
						if(response.status == true){
							$("#wishlistModal .modal-body").html(response.message);
						   $("#wishlistModal").modal('show');
						}else{
							window.location.href= "{{route("account.login")}}";
						}
					}
				});
			}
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
			AOS.init({
				duration: 700,
			});			
				
				
		</script>
		<script type="text/javascript">
			function googleTranslateElementInit() {
			  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
			}
		</script>
			<script>
	

	
	
	
	$("#contact-form").submit(function(event){
	  	event.preventDefault();
	  	var element = $(this);
	  	$.ajax({
	  		url: '{{ route("front.contact_store")}}',
	  		type: 'post',
	  		data: element.serializeArray(),
	  		dataType: 'json',
	  		success: function(response){
	  
	  			if (response["status"] == true){
					window.location.href="{{route('front.submit-response')}}";
	
					$("#name").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
					$("#email").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
					$("#phone").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
					$("#message").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
	
	
	
	  			}else{
					var errors = response['errors'];
	  			if (errors['email']){
	
					// for name
	
					if (errors['name']){
	  
	  $("#name").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['name']);
	
	 }else{
	  $("name").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
	 }
	
	
					// for email
	  
					$("#email").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['email']);
		
					}else{
						$("email").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
					}
	
	// for phone
	
	if (errors['phone']){
	  
	  $("#phone").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['phone']);
	
	 }else{
	  $("phone").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
	 }
	
	// for message
	
	
	if (errors['message']){
	  
	  $("#message").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['message']);
	
	 }else{
	  $("message").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
	 }
	
	
	
	  			}
	  
	  		}, error: function(jqXHR, exception){
	  			console.log("Something went wrong");
	  		} 
	  	})
	  });
	  
	
	
		</script>
		<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
		@yield('customJs')
	</body>
</html>