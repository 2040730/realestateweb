@extends('front.layouts.app')
@section('title')
<title>Checkout Page</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/checkout.css')}}">
@endsection
@section('content')
<section class="banner">
    <img src="https://static.vecteezy.com/system/resources/previews/011/871/820/non_2x/online-shopping-on-phone-buy-sell-business-digital-web-banner-application-money-advertising-payment-ecommerce-illustration-search-vector.jpg" alt="">
	<div class="banner-title">
		<h1>Checkout</h1>
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Checkout</li>
				</ol>
			</div>
		</div>
	</section>
</section>
    <section class="section-9 pt-6">
        <div class="container">
            <form name="orderForm" id="orderForm" action="{{ route('front.processCheckout') }}" method="post">
                <div class="row order-row">
                    <div class="col-md-8 shadow-lg">
                        <div class="sub-title">
                            <h2>Shipping Address</h2>
                        </div>
                        <div class="card border-0">
                            <div class="card-body checkout-form">
                                <div class="row">
                                    
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name" value="{{(!empty($customerAddress)) ? $customerAddress->first_name : '' }}">
                                            <p></p>
                                        </div>            
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name" value="{{(!empty($customerAddress)) ? $customerAddress->last_name : '' }}">
                                            <p></p>
                                        </div>            
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="text" name="email" id="email" class="form-control" placeholder="Email" value="{{(!empty($customerAddress)) ? $customerAddress->email : '' }}">
                                            <p></p>
                                        </div>            
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <select name="country" id="country">
                                                <option value=""> Select a Country </option>
                                            @if($countries->isNotEmpty())
                                            @foreach($countries as $country) 
                                            
                                            <option {{(!empty($customerAddress) && $customerAddress-> country_id == $country->id ) ? 'selected' : ' ' }} value="{{$country->id}}"> {{$country->name}}</option>

                                            @endforeach
                                            @endif
                                            </select>
                                            <p></p>
                                        </div>            
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <textarea name="address" id="address" cols="30" rows="3" placeholder="Address" class="form-control">{{(!empty($customerAddress)) ? $customerAddress->address : '' }}</textarea>
                                            <p></p>
                                        </div>            
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="text" name="appartment" id="appartment" class="form-control" placeholder="Apartment, suite, unit, etc. (optional)" value="{{(!empty($customerAddress)) ? $customerAddress->email : '' }}">
                                        </div>            
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <input type="text" name="city" id="city" class="form-control" placeholder="City" value="{{(!empty($customerAddress)) ? $customerAddress->city : '' }}">
                                            <p></p>
                                        </div>            
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <input type="text" name="state" id="state" class="form-control" placeholder="State" value="{{(!empty($customerAddress)) ? $customerAddress->state : '' }}">
                                            <p></p>
                                        </div>            
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <input type="text" name="zip" id="zip" class="form-control" placeholder="Zip" value="{{(!empty($customerAddress)) ? $customerAddress->zip : '' }}">
                                            <p></p>
                                        </div>            
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <input type="text" name="mobile" id="mobile" class="form-control" placeholder="Mobile No." value="{{(!empty($customerAddress)) ? $customerAddress->mobile : '' }}">
                                            <p></p>
                                        </div>            
                                    </div>
                                    

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <textarea name="order_notes" id="order_notes" cols="30" rows="2" placeholder="Order Notes (optional)" class="form-control"></textarea>
                                        </div>            
                                    </div>

                                </div>
                            </div>
                        </div>    
                    </div>

                    <div class="col-md-4 order-summ">
                        <div class="sub-title">
                            <h2>Order Summery</h3>
                        </div>                    
                        <div class="card cart-summery">
                            <div class="card-body">

                            @foreach(Cart::content() as $item)

                            <div class="d-flex justify-content-between pb-2">
                                    <div class="h6"> {{$item->name}} X {{$item->qty}}</div>
                                    <div class="h6">$ {{$item->price*$item->qty}}</div>
                                </div>
                            @endforeach

                                
                                
                                <div class="d-flex justify-content-between summery-end">
                                    <div class="h6"><strong>Subtotal</strong></div>
                                    <div class="h6"><strong>$ {{ Cart::subtotal() }}</strong></div>
                                </div>
                                
                                <div class="d-flex justify-content-between summery-end">
                                    <div class="h6"><strong>Discount</strong></div>
                                    <div class="h6"><strong id="discount_value">$ {{ $discount }}</strong></div>
                                </div>

                                <div class="d-flex justify-content-between mt-2">
                                    <div class="h6"><strong>Shipping</strong></div>
                                    <div class="h6"><strong id="shippingAmount">$ {{number_format($totalShippingCharge, 2)}}</strong></div>
                                </div>
                                <div class="d-flex justify-content-between mt-2 summery-end">
                                    <div class="h5"><strong>Total</strong></div>
                                    <div class="h5"><strong id="grandTotal">$ {{ number_format($grandTotal, 2) }}</strong></div>
                                </div>                            
                            </div>
                        </div>   

                        <div class="input-group apply-coupan mt-4">
                            <input type="text" placeholder="Coupon Code" class="form-control" name="discount_code" id="discount_code">
                            <button class="btn btn-dark" type="button" id="apply-discount">Apply Coupon</button>
                        </div> 
                        
                        <div id="discount-response-wrapper">
                        @if(Session::has('code'))
                        <div class="mt-4" id="discount-response">
                            <strong>{{ Session::get('code')->code }}</strong>
                            <a class="btn btn-sm btn-danger" id="remove-discount"> <i class="fa fa-times"></i> </a>
                        </div>
                        @endif
                        </div>
                        
                        <div class="card payment-form ">  
                            
                        <h3 class="card-title h5 mb-3">Payment Methods</h3>

                            
                            <div class="mt-1">
                                <input  type="radio" name="payment_method" value="cod" id="payment_method_one">
                                <label for="payment_method_one">Cash on Delivery</label>
                            </div>
                            
                            <div class="mt-1">
                                <input checked type="radio" name="payment_method" value="paypal" id="payment_method_one1">
                                <label for="payment_method_one1">Paypal</label>
                            </div>
                            <div class="mt-2 mb-3 d-none">
                                <input type="radio" name="payment_method" value="cod" id="payment_method_two">
                                <label for="payment_method_two">Stripe Payment Method</label>
                            </div>

                            <div class="card-body p-0 d-none" id="card-payment-form">
                                <div class="mb-3">
                                    <label for="card_number" class="mb-2">Card Number</label>
                                    <input type="text" name="card_number" id="card_number" placeholder="Valid Card Number" class="form-control">
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="expiry_date" class="mb-2">Expiry Date</label>
                                        <input type="text" name="expiry_date" id="expiry_date" placeholder="MM/YYYY" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="expiry_date" class="mb-2">CVV Code</label>
                                        <input type="text" name="expiry_date" id="expiry_date" placeholder="123" class="form-control">
                                    </div>
                                </div>
                                
                            </div> 
                            <div class="pt-4">
                             {{--<a href="#" class="btn-dark btn btn-block w-100">Pay Now</a>--}}  
                             <button type="submit" class="btn-dark btn btn-block w-100"> Pay Now </button>   
                            </div>                       
                        </div>

                            
                        <!-- CREDIT CARD FORM ENDS HERE -->
                        
                    </div>

                </div>
            </form>
        </div>
    </section>
    <img src="https://static.vecteezy.com/system/resources/previews/006/642/998/non_2x/online-shopping-on-website-e-commerce-applications-and-digital-marketing-hand-holding-smartphonwith-the-delivery-man-template-for-banner-web-landing-page-social-media-flat-design-concept-vector.jpg"
     class="delivery" alt="">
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

$("#payment_method_one").click(function(){
    if($(this).is(":checked") == true){
        $("#card-payment-form").addClass('d-none')
    }
});

$("#payment_method_two").click(function(){
    if($(this).is(":checked") == true){
        $("#card-payment-form").removeClass('d-none')
    }
});

// product order booking method 

$("#orderForm").submit(function(event){
    event.preventDefault();

    $('button[type="submit"]').prop('disabled',true)

    $.ajax({
        url: '{{route('front.processCheckout')}}',
        type: 'post',
        data: $(this).serializeArray(),
        dataType: 'json',
        success: function(response){

            var errors = response.errors;
            $('button[type="submit"]').prop('disabled', false)

        if(response.status == false){
            if(errors.first_name){
                $("#first_name").siblings("p").addClass('invalid-feedback').html(errors.first_name);
                $("#first_name").addClass('is-invalid');
            }else{
                
                $("#first_name").siblings("p").removeClass('invalid-feedback').html('');
                $("#first_name").removeClass('is-invalid');
            }
            // last name
            if(errors.last_name){
                $("#last_name").siblings("p").addClass('invalid-feedback').html(errors.last_name);
                $("#last_name").addClass('is-invalid');
            }else{
                
                $("#last_name").siblings("p").removeClass('invalid-feedback').html('');
                $("#last_name").removeClass('is-invalid');
            }
            // email
            if(errors.email){
                $("#email").siblings("p").addClass('invalid-feedback').html(errors.email);
                $("#email").addClass('is-invalid');
            }else{
                
                $("#email").siblings("p").removeClass('invalid-feedback').html('');
                $("#email").removeClass('is-invalid');
            }

            // country

            if(errors.country){
                $("#country").siblings("p").addClass('invalid-feedback').html(errors.country);
                $("#country").addClass('is-invalid');
            }else{
                
                $("#country").siblings("p").removeClass('invalid-feedback').html('');
                $("#country").removeClass('is-invalid');
            }

            // address

            if(errors.address){
                $("#address").siblings("p").addClass('invalid-feedback').html(errors.address);
                $("#address").addClass('is-invalid');
            }else{
                
                $("#address").siblings("p").removeClass('invalid-feedback').html('');
                $("#address").removeClass('is-invalid');
            }
            // city
            if(errors.city){
                $("#city").siblings("p").addClass('invalid-feedback').html(errors.city);
                $("#city").addClass('is-invalid');
            }else{
                
                $("#city").siblings("p").removeClass('invalid-feedback').html('');
                $("#city").removeClass('is-invalid');
            }

            // state

            if(errors.state){
                $("#state").siblings("p").addClass('invalid-feedback').html(errors.state);
                $("#state").addClass('is-invalid');
            }else{
                
                $("#state").siblings("p").removeClass('invalid-feedback').html('');
                $("#state").removeClass('is-invalid');
            }
            // zip
            if(errors.zip){
                $("#zip").siblings("p").addClass('invalid-feedback').html(errors.zip);
                $("#zip").addClass('is-invalid');
            }else{
                
                $("#zip").siblings("p").removeClass('invalid-feedback').html('');
                $("#zip").removeClass('is-invalid');
            }
            // mobile
            if(errors.mobile){
                $("#mobile").siblings("p").addClass('invalid-feedback').html(errors.mobile);
                $("#mobile").addClass('is-invalid');
            }else{
                
                $("#mobile").siblings("p").removeClass('invalid-feedback').html('');
                $("#mobile").removeClass('is-invalid');
            }



        }else{
              if(response.mode=="cod"){
             window.location.href="{{url('/thanks/')}}/"+response.orderId;
            }else if(response.mode=="paypal"){
                window.location.href=response.url;
            }
            }


        }

    });
});

// shipping charge filter according to the country

$("#country").change(function(){

    $.ajax({
        url: '{{route("front.getOrdersummary")}}',
        type: 'post',
        data: {country_id: $(this).val()},
        dataType: 'json',
        success: function(response){

            if(response.status ==true){
                $("#shippingAmount").html('$'+response.shippingCharge);
                $("#grandTotal").html(response.grandTotal);
            }
        }
    });
});

// discount apply functionality

$("#apply-discount").click(function(){

    $.ajax({
        url: '{{route("front.applyDiscount")}}',
        type: 'post',
        data: {code: $("#discount_code").val(), country_id: $("#country").val()},
        dataType: 'json',
        success: function(response){

            if(response.status == true){
                $("#shippingAmount").html('$'+response.shippingCharge);
                $("#grandTotal").html('$'+response.grandTotal);
                $("#discount_value").html('$'+response.discount);
                $("#discount-response-wrapper").html(response.discountString);

                
            }else{
                $("#discount-response-wrapper").html( "<span class='text-danger'>"+response.message+"</span>");
            }
        }
    });
    
});

// discount remove functionality

$('body').on('click', "#remove-discount", function(){
    $.ajax({
        url: '{{route("front.removeCoupon")}}',
        type: 'post',
        data: {country_id: $("#country").val()},
        dataType: 'json',
        success: function(response){

            if(response.status == true){
                $("#shippingAmount").html('$'+response.shippingCharge);
                $("#grandTotal").html('$'+response.grandTotal);
                $("#discount_value").html('$'+response.discount);
                $("#discount-response").html('');
                $("#discont_code").val('');
                
            }
        }
    });
});

// $("#remove-discount").click(function(){
// });

</script>

@endsection
