@extends('front.layouts.app')

@section('title')
<title>Thank you for your purchase</title>
@endsection

@section('content')


<section>
    <div class="container">
        <div class="col-md-12 text-center py-5">
        @if(Session::has('success'))

<div class="col-md-12">
   <div class="alert alert-success alert-dismissible fade show" role="alert">
     {{Session::get('success')}}
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
</div>

@endif

            <h1 style="color: white;" >Thankyou For submiting your response</h1>
        </div>
    </div>
</section>

@endsection