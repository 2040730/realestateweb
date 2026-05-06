@extends('front.layouts.app')
@section('title')
<title>View Cart</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/cart.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/cart-responsive.css')}}">

@endsection
@section('content')
<section class="banner">
	<img src="https://static.vecteezy.com/system/resources/previews/025/787/086/non_2x/online-shopping-concept-realistic-3d-shopping-cart-and-shopping-bags-online-store-illustration-vector.jpg" alt="">
	<div class="banner-title">
		<h1>View Cart</h1>
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Cart</li>
				</ol>
			</div>
		</div>
	</section>
</section>
<section class=" section-9 d-none pt-4">
	<div class="container">
		<div class="row">
			@if(Session::has('success'))
			<div class="col-md-12">
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					{{Session::get('success')}}
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			</div>
			@endif
			@if(Session::has('error'))
			<div class="col-md-12">
				<div class="alert alert-danger alert-dismissible fade show" role="alert">
					{{Session::get('error')}}
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			</div>
			@endif
			@if (Cart::count() > 0)
			<div class="col-md-8">
				<div class="table-responsive">
					<table class="table" id="cart">
						<thead>
							<tr>
								<th>Item</th>
								<th>Price</th>
								<th>Quantity</th>
								<th>Total</th>
								<th>Remove</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($cartContent as $item)
							{{--@php
							$productImage = $item->product_images->first();
							@endphp   --}}
							<tr>
								<td>
									<div class="d-flex align-items-center">
										@if(!empty($item->options->productImage->image))
										<img src="{{asset('uploads/products/'.$item->options->productImage->image)}}" class="img-thumbnail" width="200" style="width:120px; height:120px !important; object-fit:cover;">
										@else
										<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
										@endif
										<h2>{{$item->name}}</h2>
									</div>
								</td>
								<td>$ {{$item->price}}</td>
								<td>
									<div class="input-group quantity mx-auto" style="width: 100px;">
										<div class="input-group-btn">
											<button class="btn btn-sm btn-dark btn-minus p-2 pt-1 pb-1 sub" data-id="{{$item->rowId}}">
											<i class="fa fa-minus"></i>
											</button>
										</div>
										<input type="text" class="form-control form-control-sm  border-0 text-center" value="{{$item->qty}}">
										<div class="input-group-btn">
											<button class="btn btn-sm btn-dark btn-plus p-2 pt-1 pb-1 add" data-id="{{$item->rowId}}">
											<i class="fa fa-plus"></i>
											</button>
										</div>
									</div>
								</td>
								<td>
									{{$item->price*$item->qty}}
								</td>
								<td>
									<button class="btn btn-sm btn-danger" onclick="deleteItem('{{$item->rowId}}')"><i class="fa fa-times"></i></button>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card cart-summery">
					<div class="card-body">
						<div class="sub-title">
							<h2>
								Cart Summery
							</h2>
						</div>
						<div class="d-flex justify-content-between pb-2">
							<div>Subtotal</div>
							<div>$ {{ Cart::subtotal() }}</div>
						</div>
						<div class="pt-5">
							<a href="{{route('front.checkout')}}" class="btn-dark btn btn-block w-100">Proceed to Checkout</a>
						</div>
					</div>
				</div>
			</div>
			@else
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<h4>No Items found in the cart, Your Cart is Empty</h4>
						<h6 class="mt-3"><strong>Go to </strong> <a href="{{url('shop')}}">Shop Page</a></h6>
					</div>
				</div>
			</div>
			@endif    
		</div>
	</div>
</section>
<!-- cart section -->
<section class="cart-sec">
	<div class="container">
		@if(Session::has('success'))
		<div class="col-md-12">
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				{{Session::get('success')}}
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		</div>
		@endif
		@if(Session::has('error'))
		<div class="col-md-12">
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				{{Session::get('error')}}
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		</div>
		@endif
		<div class="row">
			@if (Cart::count() > 0)
			<div class="col-8">
				<div class="cart-cont">
               <div class="row titles">
                  <div class="col-1">

                  </div>
                  <div class="col-3">
                     <h3>Product Image</h3>
                  </div>
                  <div class="col-4">
                     <h3>Description</h3>
                  </div>
                  <div class="col-2">
                     <h3>Quantity</h3>
                  </div>
                  <div class="col-2">
                     <h3>Subtotal</h3>
                  </div>
               </div>
					@foreach ($cartContent as $item)
					<div class="row">
						<div class="col-1">
							<img src="{{asset('front-assets/images/check.png')}}" alt="">
						</div>
						<div class="col-3 cart-img">
							@if(!empty($item->options->productImage->image))
							<img src="{{asset('uploads/products/'.$item->options->productImage->image)}}" class="product-image">
							@else
							<img src="{{asset('admin-assets/img/default-150x150.png')}}" class="img-thumbnail" width="100%" height="200">
							@endif
						</div>
						<div class="col-4">
							<div class="cont">
								<span>{{$item->category}}</span>
								<h5>{{$item->name}}</h5>
								<p>Price: $ {{$item->price}}</p>
                        <div class="add-w">
								<button class="btn btn-sm" onclick="deleteItem('{{$item->rowId}}')"><i class="fa-solid fa-trash-can"></i> Remove</button>
                        <a href="javascript:void(0)" onclick="addToWishlist({{ $item->id }})" class="wishlist"><i class="fa-regular fa-heart"></i> Saved for later</a>

                        </div>
							</div>
						</div>
						<div class="col-2">
							<div class="input-group-btn">
								<button class="btn btn-sm btn-dark btn-minus p-2 pt-1 pb-1 sub" data-id="{{$item->rowId}}">
								<i class="fa fa-minus"></i>
								</button>
							</div>
							<input type="text" class="form-control form-control-sm  border-0 text-center" value="{{$item->qty}}">
							<div class="input-group-btn">
								<button class="btn btn-sm btn-dark btn-plus p-2 pt-1 pb-1 add" data-id="{{$item->rowId}}">
								<i class="fa fa-plus"></i>
								</button>
							</div>
						</div>
						<div class="col-2">
							<Span>$ {{$item->price*$item->qty}}</Span>
						</div>
					</div>
               <hr>
               @endforeach
				
				</div>
				
				
			</div>
			<div class="col-4 summary">
				<div class="card cart-summery">
					<div class="card-body">
						<div class="sub-title">
							<h2>
								Order Summary
							</h2>
						</div>
                  <div class="coupons">
                  <h6>Redeem coupons at checkout for savings!</h6>
                     <div class="copy-to-clipboard">
							<div class="copy-text">
								<input type="text" class="text" value="KRMP-50-50" />
								<div class="copy-btn"><button type="button" data-toggle="tooltip" data-placement="top" title="Minimum amount should be $59.99 ">
                           <i class="fa-regular fa-copy"></i></button>
								</div>
							</div>
                     <p><i class="fa-solid fa-check"></i> Hurrah! you got a discount</p>
						</div>
                  </div>
						<div class="d-flex justify-content-between pb-2 subtotal">
							<div>Subtotal</div>
							<div>$ {{ Cart::subtotal() }}</div>
						</div>
						<div class="pt-3">
							<a href="{{route('front.checkout')}}" class="btn-dark btn btn-block w-100">Proceed to Checkout</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		@else
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<h4>No Items found in the cart, Your Cart is Empty</h4>
						<h6 class="mt-3"><strong>Go to </strong> <a href="{{url('shop')}}">Shop Page</a></h6>
					</div>
				</div>
			</div>
		@endif
	</div>
	</div>
</section>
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
	$('.add').click(function(){
	      var qtyElement = $(this).parent().prev(); // Qty Input
	      var qtyValue = parseInt(qtyElement.val());
	      if (qtyValue < 25) {
	          qtyElement.val(qtyValue+1);
	
	          var rowId = $(this).data('id');
	          var newQty = qtyElement.val();
	          updateCart(rowId,newQty);    
	      }            
	  });
	
	  $('.sub').click(function(){
	      var qtyElement = $(this).parent().next(); 
	      var qtyValue = parseInt(qtyElement.val());
	      if (qtyValue > 1) {
	         qtyElement.val(qtyValue-1);
	
	         var rowId = $(this).data('id');
	         var newQty = qtyElement.val();
	          updateCart(rowId,newQty);
	      }        
	  });
	
	
	  function updateCart(rowId,qty){
	   $.ajax({
	      url: '{{route("front.updateCart")}}',
	      type: 'post',
	      data: {rowId:rowId, qty:qty},
	      dataType: 'json',
	      success: function(response){
	
	            window.location.href= '{{route("front.cart")}}';
	         
	      }
	   });
	  }
	
	  function deleteItem(rowId){
	
	   if(confirm("Are you sure you want to remove this product from the cart")){
	
	      $.ajax({
	      url: '{{route("front.deleteItem.cart")}}',
	      type: 'post',
	      data: {rowId:rowId},
	      dataType: 'json',
	      success: function(response){
	
	            window.location.href= '{{route("front.cart")}}';
	         
	      }
	   });
	  
	   }
	  }
	
</script>
<script>
   let copyText = document.querySelector(".copy-text");
copyText.querySelector("button").addEventListener("click", function () {
	let input = copyText.querySelector("input.text");
	input.select();
	document.execCommand("copy");
	copyText.classList.add("active");
	window.getSelection().removeAllRanges();
	setTimeout(function () {
		copyText.classList.remove("active");
	}, 2500);
});

</script>
@endsection