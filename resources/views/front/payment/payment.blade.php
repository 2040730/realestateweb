@extends('front.layouts.app')

@section('content')
@php
$amount=$order->grand_total;
@endphp

<section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
                    <li class="breadcrumb-item">Login</li>
                </ol>
            </div>
        </div>
    </section>

    <section class=" section-10">
        <div class="container">
       
            <div class="login-form">    
               <div id="paypal-button-container" style="    margin: 55px;text-align: center;"></div>

            </div>
        </div>
    </section>

@endsection

@section('customJs')

<script src="https://www.paypal.com/sdk/js?client-id=ARdALgvXIn2SzT16La8j1A1CBLpwv-OvPWSu49BTPdIs3HM2ydCiY2GcYevrx8z8gQIuKgUpCd6b917J" data-namespace="paypal_sdk"></script>
<script>

paypal_sdk.Buttons({
createOrder : function(data, actions){
  return actions.order.create({
    purchase_units : [{
      amount : {
        value : parseFloat("{{$amount}}")
      }
    }]
  })
},
style: {
      color:  'gold',
      shape:  'rect',
      label:  'buynow',
       size: 'responsive',
       branding: true

  },
  onApprove: function(data, actions) {
    // Capture the funds from the transaction
    return actions.order.capture().then(function(details) {
        console.log(details);
        
        location.href="{{ route('paypal.submit',[$order->id]) }}?tx="+details.id+"&st="+details.status+"&amt={{$amount}}&item_number={{$order->id}}";
       
    });
  },

}).render('#paypal-button-container');
</script>


@endsection