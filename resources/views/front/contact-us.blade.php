@extends('front.layouts.app')
@section('title')
<title>Contact Us</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/contact-us.css')}}">
@endsection
@section('content')
<section class="banner">

	<div class="banner-title">
		<h1>Contact Us</h1>
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Contact Us</li>
				</ol>
			</div>
		</div>
	</section>
</section>

<!-- contact us  -->


    <section class="contact_us">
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
                                    Golf Course Road, Sector 42, Gurgaon,</p>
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

                        <form class="contact-page-form" method="post" name="contact-form" id="contact-form"  >
                            <h3 class="title">Contact us</h3>
                            <div class="input-container">
                                <input required type="text" name="name" id="name" class="input" />
                                <label for="">Name</label>
                                <span>Name</span>
                            </div>
                            <div class="input-container">
                                <input required type="email" name="email" id="email" class="input" />
                                <label for="">Email</label>
                                <span>Email</span>
                            </div>
                            <div class="input-container">
                                <input type="tel" required name="phone" id="phone" class="input" />
                                <label for="">Phone</label>
                                <span>Phone</span>
                            </div>
							<div class="input-container">
                                <input type="tel" required name="subject" id="subject" class="input" />
                                <label for="">Property Type</label>
                                <span>Property Type</span>
                            </div>
                            <div class="input-container textarea">
                                <textarea required name="message" id="message" class="input"></textarea>
                                <label for="">Message</label>
                                <span>Message</span>
                            </div>
							<button class="submit-btn" type="submit">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section class="map_sec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 ">
                    <div class="map_inner">
                        <h4>Find Us on Google Map</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempore quo beatae quasi assumenda,
                            expedita aliquam minima tenetur maiores neque incidunt repellat aut voluptas hic dolorem
                            sequi ab porro, quia error.</p>
                        <div class="map_bind">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.6887690392114!2d77.09466807408648!3d28.45879699195158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d226ed52e5c5f%3A0xa18fe5d14c68b063!2sT%20and%20T%20Realty%20Services%20Pvt%20Ltd!5e0!3m2!1sen!2sin!4v1721645195625!5m2!1sen!2sin"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


<!-- about order section -->
<!-- about order section -->
<section class="about-order d-none">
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
@section('customJs')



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
</script>
@endsection