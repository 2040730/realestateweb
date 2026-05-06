@extends('front.layouts.app')
@section('title')
<title>Healing Gemstones</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/stone.css')}}">
@endsection

@section('content')

<section class="banner">
	<img src="{{asset('front-assets/images/StonePage[1].webp')}}" alt="">
	<div class="banner-title">
		<!-- <h1>Our Shop</h1> -->
		
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Gemstones</li>
				</ol>
			</div>
		</div>
	</section>
</section>




<!-- blog section -->
<section class="blogs">
	<div class="container">
		<div class="heading">
			<h2>Check Out Our Gemstones</h2>
		</div>
		<div class="row">

        @if($stones->isNotEmpty())
        @foreach($stones as $stone)
			<div class="col-3">
				<div class="blog-img">
                @if ($stone->image !="")
               <img src="{{asset('uploads/stones/' .$stone->image)}}" alt="" class="blogs-img">
                @endif 
				</div>
				<div class="blog-cont">
					<h4>{{$stone->name}}</h4>
					<p>{!! $stone->description !!} </p>
					<span id="stone-view">Read More <i class="fa-solid fa-chevron-right"></i></span>
				</div>
                <div class="stone-modal">
                <div class="modal-cont">
                <i class="fa-solid fa-xmark" id="close"></i>
                    <div class="img">
                    @if ($stone->image !="")
                      <img src="{{asset('uploads/stones/' .$stone->image)}}" alt="" class="blogs-img">
                    @endif 
                    </div>
                    <div class="cont">
                        <h2>{{$stone->name}}</h2>
                        <p>{!! $stone->description !!} </p>

                        <a href="{{ url('shop?stone='.$stone->id) }}"> View All {{$stone->name}} Stone Products</a>
                    </div>
                </div>
            </div>
			</div>


        @endforeach
        @endif
		</div>
	</div>
</section>

@endsection

@section('customJs')

<script>
    $(document).ready(function(){
		$('#stone-view').click(function(){
			$('.stone-modal').css("display", "flex");
		});
		$('#close').click(function(){
			$('.stone-modal').css("display", "none");
		});
		$('.stone-modal').click(function(){
			$('.stone-modal').css("display", "none");
		});
	});


</script>

@endsection