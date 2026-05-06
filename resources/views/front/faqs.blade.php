@extends('front.layouts.app')
@section('title')
<title>Help & Information - Frequently Asked Questions</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/faqs.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/faq-responsive.css')}}">
@endsection
@section('content')
<section class="banner">
	
	<div class="banner-title">
		<h1>F.A.Question </h1>
		<!-- <p>Have a Question?</p> -->
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Faqs</li>
				</ol>
			</div>
		</div>
	</section>
</section>
<!-- faqs section -->
<section class="faq-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page">
                    <div class="page-wrapper">
                        <h1>Have a Question?</h1>
                        <div class="accordion-group">
                            <h4>T and T Realty</h4>
                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-1" name="ac-group-1">
                                <label for="ac-1" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">What is TandT Realty,and What services does  it provide?  </div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>TandT Realty is a real estate consultancy firm offering a range of services related to buying, selling, and investing in real estate.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-2" name="ac-group-1">
                                <label for="ac-2" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">why do I need real estate consultancy services ?</div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>Real estate consultancy services provide expert guidance and market insights to help you make informed decisions in the complex world of real estate.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-3" name="ac-group-1">
                                <label for="ac-3" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">How can TandT Realty help me find the right property</div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>Real estate consultancy services provide expert guidance and market insights to help you make informed decisions in the complex world of real estate.</p>
                                    </div>
                                </div>

                                
                            </div>

                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-4" name="ac-group-1">
                                <label for="ac-4" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">Is TandT Realty only for buyers or can sellers benift too ?</div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>
                                            TandT Realty offers services for both buyers and sellers, including property evaluation, marketing, and negotiation assistance..</p>
                                    </div>
                             
                                </div>

                            </div>

                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-5" name="ac-group-1">
                                <label for="ac-5" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">Why is market research and alanysis essential in real estate and consultancy ? </div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>Market research and analysis help clients understand current trends, pricing, and investment potential, ensuring they make informed decisions..</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-6" name="ac-group-1">
                                <label for="ac-6" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">Can TandT Realty can assist with real estate investment strategies ?</div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>Yes, TandT Realty can help you develop investment strategies, such as rental property or commercial real estate investments, based on your goals.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-7" name="ac-group-1">
                                <label for="ac-7" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">What sets TandT Realty apart from other real estate consultancy firms ? </div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>TandT Realty stands out due to its experienced team, customer-centric approach, and in-depth knowledge of local real estate markets..</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-8" name="ac-group-1">
                                <label for="ac-8" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">Is real estate consultancy relavent for first time homebuyers ?</div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>Absolutely. Real estate consultancy is especially valuable for first-time buyers to navigate the complex process with confidence.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <input type="radio" class="ac-state" id="ac-9" name="ac-group-1">
                                <label for="ac-9" class="ac-trigger" tabindex="0">
                                    <div class="ac-title">How can I get started TandT Realty's services ?</div>
                                    <div class="ac-icon">
                                        <i class="ac-icon-close fa-solid fa-plus"></i>
                                        <i class="ac-icon-open fa-solid fa-minus"></i>
                                    </div>
                                </label>
                                <div class="ac-content">
                                    <div class="ac-content-inner">
                                        <p>You can contact TandT Realty through their website to schedule a consultation and discuss your real estate needs.</p>
                                    </div>
                                </div>
                            </div>

                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- quick actions sections -->
<section class="quick-action d-none">
	<div class="container">
		<div class="head">
			<h3>Quick Actions</h3>
            <div class="sec-line">
               <span class="sec-line1"></span>
               <span class="sec-line2"></span>
            </div>
		</div>
		<div class="row">
			<div class="col-4">
				<div class="main-sec">
					<div class="img-sec">
						<img src="{{asset('front-assets/images/order.avif')}}" alt="">
					</div>
					<div class="cont-sec">
						<h4>Track Your Order</h4>
						<p>Review your order status & updates</p>
					</div>
				</div>
			</div>
			<div class="col-4">
				<div class="main-sec">
					<div class="img-sec">
						<img src="{{asset('front-assets/images/cancel.avif')}}" alt="">
					</div>
					<div class="cont-sec">
						<h4>Return & Exchanges</h4>
						<p>How long do returns take to process</p>
					</div>
				</div>
			</div>
			<div class="col-4">
				<div class="main-sec">
					<div class="img-sec">
						<img src="{{asset('front-assets/images/contact-quick.avif')}}" alt="">
					</div>
					<div class="cont-sec">
						<h4>Contact Us</h4>
						<p>Still Need Help? Please Email Us</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- about order section -->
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