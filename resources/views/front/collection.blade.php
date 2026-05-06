@extends('front.layouts.app')
@section('title')
<title>Top-rated Karma Products Collections</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/collection.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/collection-responsive.css')}}">
@endsection
@section('content')
<section class="banner">
   <img src="{{asset('front-assets/images/Coecetion 1680x500.webp')}}" alt="">
   <div class="banner-title">
      <h1>Our Collections</h1>
   </div>
   <section class="section-5 breadcumbs">
      <div class="container">
         <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
               <li class="breadcrumb-item"><a class="white-text" href="{{route('front.home')}}">Home</a></li>
               <li class="breadcrumb-item active">Collections</li>
            </ol>
         </div>
      </div>
   </section>
</section>
<section class="our-collections">
<div class="head">
		<h3>Browse Assortment</h3>
		<h6>Sustainable style for the conscious consumer </h6>
	</div>
   <div class="landing-banner">
      <div class="banner-overlay"></div>
   </div>
   <div class="landing-content">
      <div class="container">
         <div class="row zolo-content">
            @if(getCategories()->isNotEmpty())
            @foreach(getCategories() as $category)
            <div class="col-4 vacation-rental">
               <div class="content-details">
                  <a href="{{route('front.shop', [$category->slug])}}"	>
                  <h2>{{$category->name}}</h2>
                     <div class="img-sec">
                        @if ($category->image !="")
                        <img src="{{asset('uploads/category/' .$category->image)}}" alt="" class="img-fluid hover-image">
                        @endif                                
                     </div>
                  </a>
                 
                  <!-- <a href="{{route('front.shop', [$category->slug])}}">Shop Now</a> -->
               </div>
            </div>
            @endforeach
            @endif
         </div>
      </div>
   </div>
</section>



<!-- section collections by discover -->

<section class="discover">
	<div class="head">
		<h3>Discover KarmaPledge</h3>
		<h6>Explore the karma products for every mood!</h6>
	</div>
<div class="carousel-wrap">
  <div class="owl-carousel" id="discover-slider">
    <div class="item"><img src="https://cdn.tweov.com/media/2024/04/09095419/daily-wear-banner-1.webp"></div>
    <div class="item"><img src="https://cdn.tweov.com/media/2024/03/30135558/office-wear-banner.webp"></div>
    <div class="item"><img src="https://cdn.tweov.com/media/2024/03/30135603/party-wear-banner.webp"></div>
    <div class="item"><img src="https://cdn.tweov.com/media/2024/05/16120754/mothers-day-peach-bg-ringS.webp"></div>
  </div>
</div>
</section>




{{--
<section class="hero-section">
   <div class="container">
      <div class="head">
         <h2>Collections</h2>
         <p>KarmaPledge</p>
      </div>
      <div class="card-grid">
         @if(getCategories()->isNotEmpty())
         @foreach(getCategories() as $category)
         <a href="{{route('front.shop', [$category->slug])}}" class="card">
            @if ($category->image !="")
            <img src="{{asset('uploads/category/' .$category->image)}}" alt="" class="img-fluid">
            @endif
            <div class="card__content">
               <p class="card__category">Category</p>
               <h3 class="card__heading">{{$category->name}}</h3>
            </div>
         </a>
         @endforeach
         @endif
      </div>
   </div>
</section>
--}}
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
   $(window).mousemove(function (e) {
      $(".ring").css(
          "transform",
          `translateX(calc(${e.clientX}px - 1.25rem)) translateY(calc(${e.clientY}px - 1.25rem))`
      );
       $(".view-project").css(
          "transform",
          `translateX(calc(${e.clientX}px - 1.25rem)) translateY(calc(${e.clientY}px - 1.25rem))`
      );
      $(".hover-image").mouseenter(function(){
      $('.cursor').addClass('hover');
   })
   .mouseleave(function(){
      $('.cursor').removeClass('hover');
   });
   });



   
// discover slider 

$(function() {
  $('#discover-slider').owlCarousel({
    margin: 10,
    loop: true,
    items: 1,
	dots: false,
    stagePadding: 250,
	nav: true,
	navText: ['<i class="fa-solid fa-arrow-left"></i>','<i class="fa-solid fa-arrow-right"></i>'],
  autoplay: true,
  responsive: {

0: {

  items: 1,
  stagePadding: 30,

},

900: {

  items: 1,
  stagePadding: 60,

},

1170: {

  items: 1

}

}
  });
});

	
</script>

@endsection