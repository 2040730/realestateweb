@extends('front.layouts.app')
@section('title')
<title>About Us</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/director.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/director-responsive.css')}}">

@endsection
@section('content')
<section class="banner">
	<div class="banner-title">
		<h1>Director's Message</h1> 
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Director's Message</li>
				</ol>
			</div>
		</div>
	</section>
</section>
<!-- about us section -->

<section class="about-section">

 <div class="container">

    <h2>OUR <span>Leaders</span></h2>

    <div class="row">

        <div class="col-6">


            <div class="about-cont ">

                <div class="about-title">

                    <h3>Mr. Ashish Thapar</h3>
                    <h5>Director - T and T Realty</h5>
                </div>




                <p> Real estate has come a long way and each day it is becoming more organized. With this ongoing transformation in the sector, T and T Realty has always focused on the core - Conceptualization, Planning and Budgeting. We, at T and T Realty not only help in searching the real estate properties on a retail basis but also help the developers in site evaluations, land acquisitions, project master planning, property management, project costing and revenue modelling. It also provides with an end-to-end solution to the developer related to any query with regard to any kind of property.<span id="dots">...</span>
                    <span id="more"> <br> <br>We have always acted as an advisor in finding the best property which suits the budget and requirement of the customer. We never back down from resolving the financial and legal intricacies involved in closing the transaction and finally delivering a property with the best of the interiors.</span>
                </p>

                <button onclick="myFunction()" id="myBtn">Read more</button>

            </div>
        </div>
        <div class="col-6">
            <div class="about-img">
                <img src="{{asset('front-assets/images/director.webp')}}" alt="">
            </div>
        </div>


    </div>



    <div class="row">

        <div class="col-6">


            <div class="about-img">
                <img src="{{asset('front-assets/images/director-1.webp')}}" alt="">
            </div>

        </div>

        <div class="col-6">


            <div class="about-cont">
                <div class="about-title">

                    <h3>Mr. Gurpreet Singh Ratra </h3>
                    <h5>Director - T and T Realty</h5>
                </div>
                <p>T and T Realty is not just an organisation but an Endeavour to provide knowledge and services regarding the Realty of Real Estate to the society with Trust and Transparency. We take immense pride in everything we do. The advice we give to our clients is authentic that works to their benefit. We believe that our honesty, hard work, determination, and foresight make us stand out in the market. Real Estate is a cyclical business where the uncertainty is high, but T and T adapts to these ever-growing changes and dosent let its clients down.<span id="dot">...</span>
                    <span id="more1"> <br> <br>We don’t want our clients to be in a dilemma, we want them to understand that physical environment in which they live and work is very important – be it shopping, office work, or any form of recreation. <br> <br> We have a high-performing culture that embodies Consultation, Design, Sales, and Marketing and a dedicated team of Professionals working hard to give their best according to the Principles of the company .</span>
                </p>

                <button onclick="btFunction()" id="myBtn1">Read more</button>

            </div>
        </div>
    </div>
 </div>

</section>


 <!-- counter-section -->
<!-- 
 <section class="counter-sec">
        <div class="container">
            <div class="row main-counter">
                <div class="col-3">

                    <div class="count">

                        <div class="counter-cont">
                            <p class="counter">30</p><span>+</span>
                        </div>
                        <p class="counter-text">Total Location</p>
                    </div>

                </div>

                <div class="col-3">
                    <div class="count">
                        <div class="counter-cont">

                            <p class="counter">10</p><span>+</span>

                        </div>
                        <p class="counter-text">Total Developer</p>
                    </div>
                </div>

                <div class="col-3">

                    <div class="count">
                        <div class="counter-cont">
                            <p class="counter">50</p><span>+</span>
                        </div>
                        <p class="counter-text">Total Projects</p>
                    </div>
                </div>

                <div class="col-3">

                    <div class="count">

                        <div class="counter-cont">

                            <p class="counter">50</p><span>+</span>

                        </div>
                        <p class="counter-text">Total Customer</p>
                    </div>
                </div>



            </div>
        </div>
</section> -->







<!-- blog section --> 


@endsection
@section('customJs')
<script src="{{asset('front-assets/js/about.js')}}"></script>

<script>

	// read more and read less button

function myFunction() {
            var dots = document.getElementById("dots");
            var moreText = document.getElementById("more");
            var btnText = document.getElementById("myBtn");

            if (dots.style.display === "none") {
                dots.style.display = "inline";
                btnText.innerHTML = "Read more";
                moreText.style.display = "none";
            } else {
                dots.style.display = "none";
                btnText.innerHTML = "Read less";
                moreText.style.display = "inline";
            }
        }

        function btFunction() {
            var dot = document.getElementById("dot");
            var moreText = document.getElementById("more1");
            var btnText = document.getElementById("myBtn1");

            if (dot.style.display === "none") {
                dot.style.display = "inline";
                btnText.innerHTML = "Read more";
                moreText.style.display = "none";
            } else {
                dot.style.display = "none";
                btnText.innerHTML = "Read less";
                moreText.style.display = "inline";
            }
        }





	 // counter run only once when visible in screen

	 const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        let endValue = counter.textContent;
                        let startValue = 0;
                        let updating = setInterval(() => {
                            startValue += endValue / 200;
                            counter.textContent = startValue.toFixed(0);
                            if (startValue > endValue) {
                                counter.textContent = endValue;
                                clearInterval(updating);
                                observer.unobserve(counter);
                            }
                        }, 10);
                    }
                });
            },
            { threshold: 1 }
        );
        document
            .querySelectorAll(".counter")
            .forEach((counter) => observer.observe(counter));



</script>
@endsection