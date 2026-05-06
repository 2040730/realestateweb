@extends('front.layouts.app')
@section('title')
<title>About Us</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/blogs.css')}}">


@endsection
@section('content')
<section class="banner">
	<div class="banner-title">
		 <h1>Blogs</h1>
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Blogs</li>
				</ol>
			</div>
		</div>
	</section>
</section>



    <!-- blog grid section -->

    <section class="blog-sec">
        <div class="container">
            <div class="row">
                <div class="col-4">
                    <div class="blog-grid">

                        <div class="blog-grid-img">
                            <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">                          
                        </div>
                        <div class="blog-cont">
                            <div class="blog-head">
                                <p><i class="fa-solid fa-user"></i>By Ansh</p>
                                <p><i class="fa-regular fa-calendar-days"></i>August 2 ,2024</p>
                            </div>
                            <div class="blog-title">
                                <h3>Commercial VS Residential: Which is Better for Investment?</h3>

                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. </p>


                                <div class="read-more">
                            <a href="{{route('front.blogdetail')}}">Read More</a>
                            </div>
                            </div>

                          
                            
                        </div>


                    </div>
                </div>

                <div class="col-4">
                    <div class="blog-grid">

                        <div class="blog-grid-img">
                            <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">                          
                        </div>
                        <div class="blog-cont">
                            <div class="blog-head">
                                <p><i class="fa-solid fa-user"></i>By Ansh</p>
                                <p><i class="fa-regular fa-calendar-days"></i>August 2 ,2024</p>
                            </div>
                            <div class="blog-title">
                                <h3>Commercial VS Residential: Which is Better for Investment?</h3>

                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. </p>


                                <div class="read-more">
                            <a href="{{route('front.blogdetail')}}">Read More</a>
                            </div>
                            </div>

                          
                            
                        </div>
                        

                    </div>
                </div>

                <div class="col-4">
                    <div class="blog-grid">

                        <div class="blog-grid-img">
                            <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">                          
                        </div>
                        <div class="blog-cont">
                            <div class="blog-head">
                                <p><i class="fa-solid fa-user"></i>By Ansh</p>
                                <p><i class="fa-regular fa-calendar-days"></i>August 2 ,2024</p>
                            </div>
                            <div class="blog-title">
                                <h3>Commercial VS Residential: Which is Better for Investment?</h3>

                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. </p>


                                <div class="read-more">
                            <a href="{{route('front.blogdetail')}}">Read More</a>
                            </div>
                            </div>

                          
                            
                        </div>
                        

                    </div>
                </div>

                <div class="col-4">
                    <div class="blog-grid">

                        <div class="blog-grid-img">
                            <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">                          
                        </div>
                        <div class="blog-cont">
                            <div class="blog-head">
                                <p><i class="fa-solid fa-user"></i>By Ansh</p>
                                <p><i class="fa-regular fa-calendar-days"></i>August 2 ,2024</p>
                            </div>
                            <div class="blog-title">
                                <h3>Commercial VS Residential: Which is Better for Investment?</h3>

                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. </p>


                                <div class="read-more">
                            <a href="{{route('front.blogdetail')}}">Read More</a>
                            </div>
                            </div>

                          
                            
                        </div>
                        

                    </div>
                </div>

                <div class="col-4">
                    <div class="blog-grid">

                        <div class="blog-grid-img">
                            <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">                          
                        </div>
                        <div class="blog-cont">
                            <div class="blog-head">
                                <p><i class="fa-solid fa-user"></i>By Ansh</p>
                                <p><i class="fa-regular fa-calendar-days"></i>August 2 ,2024</p>
                            </div>
                            <div class="blog-title">
                                <h3>Commercial VS Residential: Which is Better for Investment?</h3>

                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. </p>


                                <div class="read-more">
                            <a href="{{route('front.blogdetail')}}">Read More</a>
                            </div>
                            </div>

                          
                            
                        </div>
                        

                    </div>
                </div>

                <div class="col-4">
                    <div class="blog-grid">

                        <div class="blog-grid-img">
                            <img src="{{asset('front-assets/images/commercial-1.webp')}}" alt="">                          
                        </div>
                        <div class="blog-cont">
                            <div class="blog-head">
                                <p><i class="fa-solid fa-user"></i>By Ansh</p>
                                <p><i class="fa-regular fa-calendar-days"></i>August 2 ,2024</p>
                            </div>
                            <div class="blog-title">
                                <h3>Commercial VS Residential: Which is Better for Investment?</h3>

                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. </p>


                                <div class="read-more">
                            <a href="{{route('front.blogdetail')}}">Read More</a>
                            </div>
                            </div>

                          
                            
                        </div>
                        

                    </div>
                </div>

               


             


               


                






            </div>
        </div>
    </section>


    

@endsection
@section('customJs')
<script src="{{asset('front-assets/js/about.js')}}"></script>
@endsection