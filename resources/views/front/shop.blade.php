@extends('front.layouts.app')
@section('title')
<title>Buy The Best Paper Roll Products</title>
<title>Crystal Trees</title>
@endsection
@section('css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
<link rel="stylesheet" href="/resources/demos/style.css">
<link rel="stylesheet" href="{{asset('front-assets/css/shop.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/shop-responsive.css')}}">
@endsection
@section('content')
<section class="banner">
	<!-- <img src="{{asset('front-assets/images/shop.jpg')}}" alt=""> -->
	<div class="banner-title">
		 <h1>Properties</h1> 
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Properties</li>
				</ol>
			</div>
		</div>
	</section>
</section>
<section class="section-6  main-shop-page">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-3 sidebar">
				<div class="filter-overlay">
					<div class="main-sidebar">
						<div class="mob-btn d-none">
							<i class="fa-solid fa-xmark"></i>
						</div>
						<div class="sub-title mob-s mt-5">
							<h2>Filter By Collections</h2>
						</div>
						<div class="card">
							<div class="card-body">
								<div class="accordion accordion-flush" id="accordionExample">
									@if($categories->isNotEmpty())
									@foreach($categories as $key => $category)
									<div class="accordion-item">
										@if($category->sub_category->isNotEmpty())
										<h2 class="accordion-header" id="headingOne">
											<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne-{{ $key }}" aria-expanded="false" aria-controls="collapseOne-{{ $key }}">
											{{$category->name}}
											</button>
										</h2>
										@else 
										<a href="{{route('front.shop', $category->slug)}}" class="nav-item nav-link {{ ($categorySelected == $category->id)? 'text-primary' : '' }}">{{$category->name}}</a>
										@endif
										@if($category->sub_category->isNotEmpty())
										<div id="collapseOne-{{ $key }}" class="accordion-collapse collapse {{ ($categorySelected == $category->id)? 'show' : '' }}" aria-labelledby="headingOne" data-bs-parent="#accordionExample" style="">
											<div class="accordion-body">
												<div class="navbar-nav">
													@foreach($category->sub_category as $subCategory)  
													<a href="{{route('front.shop',[$category->slug, $subCategory->slug] )}}" class="nav-item nav-link {{ ($subCategorySelected == $subCategory->id)? 'text-primary' : '' }} ">{{$subCategory->name}}</a>
													@endforeach                                           
												</div>
											</div>
										</div>
										@endif
									</div>
									@endforeach
									@endif
								</div>
							</div>
						</div>
						<div class="sub-title mt-5 d-none">
							<h2>Pricing Filter</h2>
						</div>
						<div class="card d-none">
							<div class="card-body">
								<input type="text" class="js-range-slider" name="my_range" value="" />
							</div>
						</div>
						<div class="sub-title mt-5">
							<h2>Filter by Locations</h2>
						</div>
						<div class="check-filter">
							<div class="card intenstone" id="gemstones">
								@if($stones->isNotEmpty())
								@foreach($stones as $stone)
								<div class="card-body">
									<div class="form-check mb-2">
										<input {{ (in_array($stone->id, $stonesArray)) ? 'checked' : '' }} class="form-check-input stone-label" type="checkbox" name="stone[]" value="{{ $stone->id }}" id="stone-{{$stone->id}}" >
										<label class="form-check-label" for="stone-{{$stone->id}}">
										{{$stone->name}}
										</label>
									</div>
								</div>
								@endforeach 
								@endif 
							</div>
							<!-- <span  id="view-stone">View More Stones <i class="fa-solid fa-chevron-down fa-fw"></i></span> -->
						</div>
						<div class="sub-title mt-5">
							<h2>Filter by Developers</h2>
						</div>
						<div class="card intenstone" id="intensions">
							@if($brands->isNotEmpty())
							@foreach($brands as $brand)
							<div class="card-body">
								<div class="form-check mb-2">
									<input {{ (in_array($brand->id, $brandsArray)) ? 'checked' : '' }} class="form-check-input brand-label" type="checkbox" name="brand[]" value="{{ $brand->id }}" id="brand-{{$brand->id}}" >
									<label class="form-check-label" for="brand-{{$brand->id}}">
									{{$brand->name}}
									</label>
								</div>
							</div>
							@endforeach 
							@endif  
						</div>
						<div class="sub-title d-none mt-5">
							<h2>Filter by Colors</h2>
						</div>
						<div class="card color d-none">
							<div class="card-body">
								<div class="form-check mb-2">
									<input class="form-check-input brand-label" type="checkbox" name=" " value="" id="purple" >
									<label class="form-check-label" >
									Red
									</label>
								</div>
								<div class="form-check mb-2">
									<input class="form-check-input brand-label" type="checkbox" name=" " value="" id="green" >
									<label class="form-check-label" >
									Green
									</label>
								</div>
								<div class="form-check mb-2">	
									<input class="form-check-input brand-label" type="checkbox" name=" " value="" id="yellow" >
									<label class="form-check-label" >
									Yellow
									</label>
								</div>
								<div class="form-check mb-2">
									<input class="form-check-input brand-label" type="checkbox" name=" " value="" id="cyan" >
									<label class="form-check-label" >
									Cyan
									</label>
								</div>
							</div>
						</div>
						<div class="sub-title mt-5">
							<a class="reset-btn" href="{{url('shop')}}">Reset All Filter</a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-9">
				<div class="row pb-3">
					<div class="top-filters d-none">
							
						
						<div class="sort-products">
							<div class="mobile-filter d-none">
								<button>
								<img src="{{asset('front-assets/images/filter.png')}}" alt="">
								</button>
								<span>Filters </span>
							</div>

							<div class="sub-title ">
							<a class="reset-btn" href="{{url('shop')}}">Reset All Filter</a>
						    </div>
							<div class="ml-2 d-none">
								{{--    
								<div class="btn-group">
									<button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">Sorting</button>
									<div class="dropdown-menu dropdown-menu-right">
										<a class="dropdown-item" href="#">Latest</a>
										<a class="dropdown-item" href="#">Price High</a>
										<a class="dropdown-item" href="#">Price Low</a>
									</div>
								</div>
								--}}                                      
								<select name="sort" id="sort">
								<option value="latest" {{ ($sort == 'latest') ? 'selected' : '' }}>Latest Products</option>
								<option value="best-seller" {{ ($sort == 'best-seller') ? 'selected' : '' }}>Best Seller</option>
								<option value="price_desc" {{ ($sort == 'price_desc') ? 'selected' : '' }}>Price High to Low</option>
								<option value="price_asc" {{ ($sort == 'price_asc') ? 'selected' : '' }}>Price Low to High</option>
								<option value="sold-out" {{ ($sort == 'sold-out') ? 'selected' : '' }}>Out of Stock</option>
								</select>                               
							</div>
						</div>
					</div>
					<!-- product section -->
					<section class="product-sec d-none">
						<div class="container">
							<div class="row">
								@if ($products->isNotEmpty())
								@foreach ($products as $product)
								<div class="col-4">
									<div class="product-card">
										<div class="img-sec">
											<a href="{{route('front.product', $product->slug)}}" class="product-img">
											@php
											$productImage = $product->product_images->first();
											@endphp
											@if(!empty($productImage->image))
											<img src="{{asset('uploads/products/'.$productImage->image)}}">
											@else
											<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
											@endif
											</a>
											<a href="javascript:void(0)" onclick="addToCart({{ $product->id }})" class="add-to-cart"><img src="{{asset('front-assets/images/add-to-cart.png')}}" alt=""></a>
											<a href="javascript:void(0)" onclick="addToWishlist({{ $product->id }})" class="wishlist"><i class="fa-regular fa-heart"></i></a>
										</div>
										<div class="product-des">
											<a href="{{route('front.product', $product->slug)}}">
												<h4>{{$product->title}}</h4>
											</a>
											<div class="dash"></div>
											<p>{!! $product->description !!}</p>
											<div class="price-sec">
												<span> ${{$product->price}}</span>
												<a href="#" class="buy">
												<span>Buy Now</span>
												<img src="{{asset('front-assets/images/right-arrow.png')}}" alt="">
												</a>
											</div>
										</div>
									</div>
								</div>
								@endforeach
								@endif
								<div class="load-btn">
								</div>
							</div>
						</div>
					</section>
					<!-- product listing -->
				
					<section class="property-listing">
						<div class="container">
							<div class="row">
							@if ($products->isNotEmpty())
							@foreach ($products as $product)
								<div class="col-4">
									<div class="card-sec">
										<div class="img-c">
											@php
											$productImage = $product->product_images->first();
											@endphp
											<a href="{{route('front.product', $product->slug)}}" class="product-img">
											@if(!empty($productImage->image))
											<img src="{{asset('uploads/products/'.$productImage->image)}}">
											@else
											<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
											@endif 
											</a>
										</div>
										<div class="card-body">
											<div class="card-content">
												<div class="card-title">
													<h3>{{$product->title}}</h3>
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
														<a href="{{route('front.product', $product->slug)}}">Details</a>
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
		 
					<div class="col-md-12 pt-5">
						{{$products->links()}}
						{{--
						<nav aria-label="Page navigation example">
							<ul class="pagination justify-content-end">
								<li class="page-item disabled">
									<a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
								</li>
								<li class="page-item"><a class="page-link" href="#">1</a></li>
								<li class="page-item"><a class="page-link" href="#">2</a></li>
								<li class="page-item"><a class="page-link" href="#">3</a></li>
								<li class="page-item">
									<a class="page-link" href="#">Next</a>
								</li>
							</ul>
						</nav>
						--}}
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
@section('customJs')
<script src="https://code.jquery.com/ui/1.13.3/jquery-ui.js"></script>
<script src="{{asset('front-assets/js/shop.js')}}"></script>
<script>
	rangeSlider = $(".js-range-slider").ionRangeSlider({
	
	    type: "double",
	    min: 0,
	    max: 50,
	    from: {{ ($priceMin) }},
	    step: 10,
	    to:  {{ ($priceMax) }},
	    skin: "round",
	    max_postfix: "+",
	    prefix: "$",
	    onFinish: function(){
	        apply_filters();
	    }
	
	});	
	
	// saving the instance
	
	var slider = $(".js-range-slider").data("ionRangeSlider");
	
	
	$(".brand-label").change(function(){
	    apply_filters();
	});
	
	
	$("#sort").change(function(){
	  apply_filters();
	});
	
	function apply_filters(){
	 var brands = [];
	
	 $(".brand-label").each(function(){
	
	    if ($(this).is(":checked") == true){
	        brands.push($(this).val());
	    }
	
	 });
	
	var url = '{{url()->current() }}?';
	
	
	// Brand filter
	if(brands.length>0){
	    url += '&brand='+brands.toString()
	}
	
	// price range filter
	
	url += '&price_min='+slider.result.from+ '&price_max='+slider.result.to;
	
	
	//sorting filter
	
	url += '&sort='+$("#sort").val()
	
	window.location.href = url;
	}
</script>
<script>
	$( function() {
	    var availableTags = [
			@if ($products->isNotEmpty())
			@foreach ($products as $product)
			 "{{$product->title}}",
			@endforeach
			@endif
	
	
	
	    ];
	    $( "#tags" ).autocomplete({
	      source: availableTags
	    });
	  } );
	
	
	
	  rangeSlider = $(".js-range-slider").ionRangeSlider({
	
	type: "double",
	min: 0,
	max: 50,
	from: {{ ($priceMin) }},
	step: 10,
	to:  {{ ($priceMax) }},
	skin: "round",
	max_postfix: "+",
	prefix: "$",
	onFinish: function(){
		apply_filters();
	}
	
	});	
	  // stones filter
	var slider = $(".js-range-slider").data("ionRangeSlider");
	
	
	$(".stone-label").change(function(){
	    apply_filters();
	});
	
	
	$("#sort").change(function(){
	  apply_filters();
	});
	
	function apply_filters(){
	 var stones = [];
	
	 $(".stone-label").each(function(){
	
	    if ($(this).is(":checked") == true){
	        stones.push($(this).val());
	    }
	
	 });
	
	 var brand = [];
	
	 $(".brand-label").each(function(){
	
	    if ($(this).is(":checked") == true){
	        brand.push($(this).val());
	    }
	
	 });
	
	var url = '{{url()->current() }}?';
	
	
	// Brand filter
	if(brand.length > 0){
	    url += '&brand='+brand.toString();
	}
	if(stones.length > 0){
	    url += '&stone='+stones.toString();
	}
	
	// price range filter
	
	url += '&price_min='+slider.result.from+ '&price_max='+slider.result.to;
	
	
	//sorting filter
	
	url += '&sort='+$("#sort").val();
	
	window.location.href = url;
	}
	
	
	
</script>
@endsection