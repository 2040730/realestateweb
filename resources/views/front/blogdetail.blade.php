@extends('front.layouts.app')
@section('title')
<title>About Us</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/blogdetail.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/about-responsive.css')}}">

@endsection
@section('content')
<section class="banner">
	<div class="banner-title">
		<!-- <h1>About Us</h1> -->
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">About Us</li>
				</ol>
			</div>
		</div>
	</section>
</section>



<section class="blog-page-sec">
        <div class="container">
            <div class="row">
                <div class="col-8">
                    <div class="blog-page">

                        <div class="blog-page-img">
                            <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">

                        </div>
                        <div class="blog-page-cont">
                            <div class="blog-page-head">
                                <p><i class="fa-solid fa-user"></i>By Ansh</p>
                                <p><i class="fa-regular fa-calendar-days"></i>August 2 ,2024</p>
                            </div>
                            <div class="blog-page-title">
                                <h3>Commercial VS Residential: Which is Better for Investment?</h3>

                                <p>Quisque pretium fermentum quam, sit amet cursus ante sollicitudin vel. Morbi
                                    consequat risus consequat, porttitor orci sit amet, iaculis nisl. Integer quis
                                    sapien neceli ultrices euismod sit amet id lacus. Sed a imperdiet erat. Duis eu est
                                    dignissim lacus dictum hendrerit quis vitae mi. Fusce eu nulla ac nisi cursus
                                    tincidun. Interdum et malesuada fames ac ante ipsum primis in faucibus. Integer
                                    tristique sem eget leo faucibus porttitor. Nulla vitae metus tincidunt, varius nunc
                                    quis, porta nulla. Pellentesque vel dui nec libero auctor pretium id sed arcu. Nunc
                                    consequat diam id nisl blani dinisim. Etiam commodo diam dolor, at scelerisque sem
                                    finibus sit amet. Curabitur id lectus eget purus finibus laoreet.</p>
                            </div>


                            <div class="blog-author">
                                <p>Quisque pretium fermentum quam, sit amet cursus ante sollicitudin vel. Morbi
                                    consequat risus consequat, porttitor orci sit amet, iaculis nisl. Integer quis
                                    sapien neceli ultrices euismod sit amet id lacus. Sed a imperdiet erat. Duis eu est
                                    dignissim lacus dictum hendrerit quis vitae mi. Fusce eu nulla ac nisi cursus
                                    tincidun. Interdum et malesuada fames ac ante ipsum primis in faucibus.
                                </p>

                                <span>Ansh Bhatnagar</span>
                            </div>

                            <div class="blog-other">
                                <div class="row">
                                    <div class="col-6">

                                        <div class="blog-other-img">
										<img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">
                                        </div>


                                    </div>
                                    <div class="col-6">

                                        <div class="blog-other-img">
										<img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">
                                        </div>

                                    </div>
                                </div>
                            </div>







                            <div class="blog-page-benefits">
                                <h3>Benefits of Commercial Property</h3>

                                <div class="benefits-item">

                                    <h5>Benefits</h5>
                                    <ul class="benefits-list">


                                        <li><i class="fa-solid fa-circle"></i> Higher rental income, resulting in a higher earning potential</li>
                                        <li> <i class="fa-solid fa-circle"></i> Higher rental income, resulting in a higher earning potential</li>
                                        <li><i class="fa-solid fa-circle"></i> Higher rental income, resulting in a higher earning potential</li>
                                        <li><i class="fa-solid fa-circle"></i> Higher rental income, resulting in a higher earning potential</li>


                                    </ul>


                                    <h5>Drawbacks</h5>

                                    <ul class="benefits-list">
									<li><i class="fa-solid fa-circle"></i> Higher rental income, resulting in a higher earning potential</li>
                                        <li> <i class="fa-solid fa-circle"></i> Higher rental income, resulting in a higher earning potential</li>
                                        <li><i class="fa-solid fa-circle"></i> Higher rental income, resulting in a higher earning potential</li>
                                        <li><i class="fa-solid fa-circle"></i> Higher rental income, resulting in a higher earning potential</li>
                                    </ul>

                                </div>

                            </div>


                        </div>

                    </div>
                </div>

                <div class="col-4 sidebar">
                    <div class="blog-sidebar">


                        <h3>Recent Posts</h3>
                        <ul class="blog-sidebar-list">
                            <li>

                                <div class="blog-sidebar-img">
                                   
                                    <a href=""> <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">
                                    </a>

                                    <div class="blog-link">

                                    <a href=""><h6>How Booking our Hotel ResortUsing Websites?</h6></a>

                                    <p>March 19,2024</p>
                                    </div>
                                </div>

                            </li>

                            <li>

                                <div class="blog-sidebar-img">
                                   
                                    <a href=""> <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">
                                    </a>

                                    <div class="blog-link">

                                    <a href=""><h6>How Booking our Hotel ResortUsing Websites?</h6></a>

                                    <p>March 19,2024</p>
                                    </div>

                                    


                                </div>

                            </li>

                            <li>

                                <div class="blog-sidebar-img">
                                   
								<a href=""> <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">
								</a>

                                    <div class="blog-link">

                                    <a href=""><h6>How Booking our Hotel ResortUsing Websites?</h6></a>

                                    <p>March 19,2024</p>
                                    </div>

                                    


                                </div>

                            </li>

                            <li>

                                <div class="blog-sidebar-img">
                                   
								  <a href=""> <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">
								  </a>

                                    <div class="blog-link">

                                    <a href=""><h6>How Booking our Hotel ResortUsing Websites?</h6></a>

                                    <p>March 19,2024</p>
                                    </div>

                                </div>

                            </li>

                        </ul>



                    </div>

                </div>
            </div>
        </div>
    </section>



   

    

@endsection
@section('customJs')
<script src="{{asset('front-assets/js/about.js')}}"></script>
@endsection