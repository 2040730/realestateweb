

@extends('front.layouts.app')
@section('title')
<title>About Us</title>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('front-assets/css/terms.css')}}">
<link rel="stylesheet" href="{{asset('front-assets/css/about-responsive.css')}}">

@endsection
@section('content')
<section class="banner">
	<div class="banner-title">
		 <h1>Terms & Condit...</h1>
	</div>
	<section class="section-5 breadcumbs">
		<div class="container">
			<div class="light-font">
				<ol class="breadcrumb primary-color mb-0">
					<li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
					<li class="breadcrumb-item active">Terms & Conditions</li>
				</ol>
			</div>
		</div>
	</section>
</section>


<section class="term-section">
        <div class="container">
            <div class="row">
                <div class="col2">

                    <div class="term-cont-sec">
                  

                    <div class="term-cont">
                        <h3>Introduction</h3>
                        <p>These standard terms & conditions written on this website shall manage your use of our website https://www.tandtrealty.in/</p>
                    </div>
                    <div class="term-cont">
                        <h3>Intellectual Property Rights</h3>
                        <p>Other than the content you own, under these terms, T and T Realty and/or its licensors own all the intellectual property rights and materials contained in this website</p>
                    </div>

                    <div class="term-cont">
                        <h3>No Warranties</h3>
                        <p>This Webpage is provided “as is,” with all faults, and T and T Realty expresses no representations or warranties of any kind related to this Webpage or the contents contained on this Website.</p>
                    </div>

                    <div class="term-cont">
                        <h3>Limitation of liability</h3>
                        <p>In no event shall T and T Realty, or any of its directors and employees, be held liable for anything coming out of or in any way connected with your use of this Website whether such liability is under contract. T and T Realty, including its directors and employees, shall not be held liable for any indirect, consequential or special liability coming out of or in any way related to your use of this Website.</p>
                    </div>

                    <div class="term-cont">
                        <h3>Indemnification</h3>
                        <p>You hereby indemnify to the fullest extent T and T Realty from and against any and/or all liabilities, costs, demands, causes of action, damages and expenses arising in any way related to your breach of any of the provisions of these Terms.</p>
                    </div>

                    <div class="term-cont">
                        <h3>Variation of Terms</h3>
                        <p>T and T Realty is permitted to revise these Terms at any time as it sees fit, and by using this Website you are expected to review these Terms on a regular basis.</p>
                    </div>

                    <div class="term-cont">
                        <h3>Assignment
                        </h3>
                        <p>T and T Realty is allowed to assign, transfer, and subcontract its rights and/or obligations under these Terms without any notification. However, you are not allowed to assign, transfer, or subcontract any of your rights and/or obligations under these Terms.</p>
                    </div>

                    <div class="term-cont">
                        <h3>Entire Agreement</h3>
                        <p>These Terms constitute the entire agreement between T and T Realty and you in relation to your use of this Website, and supersede all prior agreements and understandings.</p>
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