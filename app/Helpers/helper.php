<?php
 
use App\Mail\OrderEmail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Country;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Mail;




function getCategories(){
    return Category::orderBy('name', 'ASC')
    ->with('sub_category')
    ->where('status', 1)
    ->where('showHome','Yes')
    ->get();
}

function getProductImage($productId){

    return ProductImage::where('product_id', $productId)->first();
} 

function orderEmail($orderId, $userType="customer"){

    $order = Order::where('id', $orderId)->with('items')->first();

    if($userType == 'customer'){
      $subject = 'Thankyou for your order';
      $email = $order->email;
    } else{
        $subject = 'You have recieved an email';
        $email = env('ADMIN_EMAIL');
    }

    $mailData = [
        'subject' => $subject,
        'order' => $order,
        'userType' => $userType
    ];

    Mail::to($email)->send(new OrderEmail($mailData));
}

function getCountryInfo($id){
   return Country::where('id', $id)->first();
}

?>

<?php

use App\Models\SubCategory;

function getsubCategories(){
    return SubCategory::orderBy('name', 'ASC')
    ->where('status', 1)
    ->where('showHome','Yes')
    ->get();
}

?>
<?php

use App\Models\Brand;

function getBrands(){
    return Brand::orderBy('name', 'asc')
    ->where('status', 1)
    ->get();
}

?>

<?php

use App\Models\Stone;

function getStones(){
    return Stone::orderBy('name', 'asc')
    ->where('status', 1)
    ->where('showHome','Yes')
    ->get();
}

?>