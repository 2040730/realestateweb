<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Country;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CustomerAddress;
use App\Models\ShippingCharge;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use App\Models\DiscountCoupon; 





class CartController extends Controller
{
    public function addToCart(Request $request){

        $product = Product::with('product_images')->find($request->id);
        if($product == null){
            return response()->json([
                'status' => flase,
                'messgage' => 'Product not found'
            ]);
        }
        if(Cart::count() > 0){
            // echo "Product already in cart";
            // Product Found in cart
            // check if this product already in the cart
            // Return a message that product already in your cart
            // if product not found in the cart than add the product in the cart page
            $cartContent = Cart::content();
            $productAlreadyExist = false;

            foreach($cartContent as $item){

                if($item->id == $product->id){
                    $productAlreadyExist = true;
                }
            }

            if($productAlreadyExist == false){
             Cart::add($product->id, $product->title, 1, $product->price, ['productImage' => (!empty
             ($product->product_images)) ? $product->product_images->first() : '']);


             $status = true;
             $message = $product->title.'added in your cart successfully...';
             
            session()->flash('success', $message);

            }else{
                $status = false;
                $message = $product->title.' already added in cart';
            }
        }else{

            Cart::add($product->id, $product->title, 1, $product->price, ['productImage' => (!empty($product->product_images)) ? $product->product_images->first() : '']);
             
            $status = true;
            $message = $product->title.'added in your cart successfully...';
            session()->flash('success', $message);

        }
        return response()->json([
            'status' => $status,
            'message' => $message,
        ]);

    }

    public function cart(){

        $products = Product::where('status', 1);
        $cartContent = Cart::content();
        $data['products'] = $products;
        $data['cartContent'] = $cartContent;
        // dd($cartContent);
        return view('front.cart', $data);
    }

    public function updateCart(Request $request){

        $rowId = $request->rowId;
        $qty = $request->qty;

        $itemInfo = Cart::get($rowId);
        $product = Product::find($itemInfo->id);

        // check product qty availability

        if($product->track_qty == 'Yes'){

            if($qty <= $product->qty ){
                Cart::update($rowId, $qty);
                $message = 'Cart updated successfully...';
                $status = true;
                session()->flash('success', $message);

            }else{
                // $message = ' Only '.$qty-1.' Products available in the stock';
                $message = 'Product out of Stock';
                $status = false;
                session()->flash('error', $message);

            }
        }else{
                Cart::update($rowId, $qty);
                $message = 'Cart updated successfully...';
                $status = true;
                session()->flash('success', $message);
        }


        return response()->json([
            'status' => $status,
            'message' => $message,
        ]);

    }

    public function deleteItem(Request $request){
        $rowId = $request->rowId;


        $itemInfo = Cart::get($rowId);
         if($itemInfo == null){
            $errorMessage = 'Item not found in the Cart';

            session()->flash('error', $errorMessage);
            return response()->json([
                'status' => false,
                'message' => $errorMessage,
            ]);
         }

         Cart::remove($request->rowId);

         $message = 'Item removed from the cart successfully..';

        session()->flash('success', $message);

            return response()->json([
                'status' => true,
                'message' => $message,
            ]);
    }

    // checkout functionality

    public function checkout(){ 

        $discount = 0;

        // If cart is empty redirect to cart page

        if(Cart::count() == 0){
            return redirect()->route('front.cart');
        }

        // If cart is not empty logged in than  redirect to checkout page

        if(Auth::check() == false ){

            if(!session()->has('url.intended')){
                session(['url.intended' => url()->current()]);
            }
            return redirect()->route('account.login');
        }

        $customerAddress = CustomerAddress::where('user_id', Auth::user()->id)->first();

        session()->forget('url.intended');

        $countries = Country::orderBy('name','ASC')->get();
        $subTotal = Cart::subtotal('2','.',''); 

        
         // Apply discount here

         if(session()->has('code')){
            $code = session()->get('code');
            
            if($code->type == 'percent'){
                $discount = ($code->discount_amount/100)*$subTotal;
            }else{
                $discount = $code->discount_amount;
            }
        }
        

        // calculate shipping

        if($customerAddress != ''){
            
            $userCountry = $customerAddress->country_id;
            $shippingInfo = ShippingCharge::where('country_id', $userCountry)->first();
            
            $totalQty = 0;
            $totalShippingCharge = 0;
            $grandTotal = 0;
            foreach(Cart::content() as $item){
                $totalQty += $item->qty;
            }
            // $totalShippingCharge = $totalQty*$shippingInfo->amount;
            $grandTotal = ($subTotal-$discount)+$totalShippingCharge;

        }else{
            $totalShippingCharge = 0;
            $grandTotal = ($subTotal-$discount);

        }
        return view('front.checkout',[
            'countries' => $countries,
            'customerAddress' => $customerAddress,
            'totalShippingCharge' => $totalShippingCharge,
            'discount' => $discount,
            'grandTotal' => $grandTotal,
            

        ]);
    }
    

    public function processCheckout(Request $request){


        $validator = Validator::make($request->all(),[

            // Step 1 apply validation

            'first_name'=> 'required|min:3', 
            'last_name'=> 'required',
            'email'=> 'required', 
            'country'=> 'required',
            'address'=> 'required|min:10',
            'city'=> 'required',
            'state'=> 'required',
            'zip'=> 'required',
            'mobile'=> 'required',

        ]);

        if($validator->fails()){
            return response()->json([
                'message' => 'please fix the errors',
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }


        // Step 2 save customer data

        $user = Auth::user();
 
        CustomerAddress::updateOrCreate(
            ['user_id' => $user->id],
            [
                'user_id' => $user->id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'country_id' => $request->country,
                'mobile' => $request->mobile,
                'address' => $request->address,
                'appartment' => $request->appartment,
                'city' => $request->city,
                'state' => $request->state,
                'zip' => $request->zip,
            ]
        );

        // Step 3 store data in orders table

        if($request->payment_method == 'cod'){
            $discountCodeId = '';
            $promoCode = '';
            $shipping = 0;
            $discount = 0;
            $subTotal = Cart::subtotal(2,'.','');
            $grandTotal = $subTotal+$shipping;


            // Apply discount here

            if(session()->has('code')){
                $code = session()->get('code');
                
                if($code->type == 'percent'){
                    $discount = ($code->discount_amount/100)*$subTotal;
                }else{
                    $discount = $code->discount_amount;
                }
                $discountCodeId = $code->id;
                $promoCode = $code->code;
            }

            // calculate shipping
            $shippingInfo = ShippingCharge::where('country_id', $request->country)->first();
            $totalQty = 0;
            foreach(Cart::content() as $item){
                $totalQty += $item->qty;
            }

            if($shippingInfo != null){

                $shipping = $shippingInfo->amount;
                // per product shipping
                // $shippingCharge =  $totalQty*$shippingInfo->amount;
                $grandTotal = ($subTotal-$discount)+$shipping;
            
            }else{
                $shippingInfo = ShippingCharge::where('country_id', 'rest_of_world')->first();

                $shipping =  $shippingInfo->amount;
                // per product shipping
                // $shippingCharge =  $totalQty*$shippingInfo->amount;
                $grandTotal = ($subTotal-$discount)+$shipping;

            }
            
            $order = new Order;
            $order->subtotal = $subTotal;
            $order->shipping = $shipping;
            $order->grand_total = $grandTotal;
            $order->payment_status = 'not paid';
            $order->status = 'pending';
            $order->mode = 'COD';
            $order->discount = $discount;
            $order->coupon_code_id = $discountCodeId;
            $order->coupon_code = $promoCode;
            $order->user_id = $user->id;
            $order->first_name = $request->first_name;
            $order->last_name = $request->last_name;
            $order->email = $request->email;
            $order->mobile = $request->mobile;
            $order->address = $request->address;
            $order->appartment = $request->appartment;
            $order->state = $request->state;
            $order->city = $request->city;
            $order->zip = $request->zip;
            $order->notes = $request->order_notes;
            $order->country_id = $request->country;
            $order->save();


        // Step 4 store order items in order table

            foreach (Cart::content() as $item){
                $orderItem = new OrderItem;
                $orderItem->product_id = $item->id;
                $orderItem->order_id = $order->id;
                $orderItem->name = $item->name;
                $orderItem->qty = $item->qty;
                $orderItem->price = $item->price;
                $orderItem->total = $item->price*$item->qty;
                $orderItem->save();
                
            // Product stock update functionality

                $productData = Product::find($item->id);
                if($productData->track_qty == 'Yes'){
    
                 $currentQty = $productData->qty;
                 $updatedQty = $currentQty - $item->qty;
                 $productData->Qty = $updatedQty;
                 $productData->save();
    
                } 
            
            }

            // send Order Email
            orderEmail($order->id);

            session()->flash('success', 'You have successfully placed your order');
            Cart::destroy();

            session()->forget('code');
            return response()->json([
                'message' => 'Order Saved Successfully',
                'orderId' => $order->id,
                'status' => true,
                "mode"=>"cod"
            ]);
        } elseif($request->payment_method == 'paypal') {
            $discountCodeId = '';
            $promoCode = '';
            $shipping = 0;
            $discount = 0;
            $subTotal = Cart::subtotal(2,'.','');
            $grandTotal = $subTotal+$shipping;


            // Apply discount here

            if(session()->has('code')){
                $code = session()->get('code');
                
                if($code->type == 'percent'){
                    $discount = ($code->discount_amount/100)*$subTotal;
                }else{
                    $discount = $code->discount_amount;
                }
                $discountCodeId = $code->id;
                $promoCode = $code->code;
            }

            // calculate shipping
            $shippingInfo = ShippingCharge::where('country_id', $request->country)->first();
            $totalQty = 0;
            foreach(Cart::content() as $item){
                $totalQty += $item->qty;
            }

            if($shippingInfo != null){

                $shipping = $shippingInfo->amount;
                // per product shipping
                // $shippingCharge =  $totalQty*$shippingInfo->amount;
                $grandTotal = ($subTotal-$discount)+$shipping;
            
            }else{
                $shippingInfo = ShippingCharge::where('country_id', 'rest_of_world')->first();

                $shipping =  $shippingInfo->amount;
                // per product shipping
                // $shippingCharge =  $totalQty*$shippingInfo->amount;
                $grandTotal = ($subTotal-$discount)+$shipping;

            }
            
            $order = new Order;
            $order->subtotal = $subTotal;
            $order->shipping = $shipping;
            $order->grand_total = $grandTotal;
            $order->payment_status = 'not paid';
            $order->status = 'pending';
            $order->mode = 'PAYPAL';
            $order->discount = $discount;
            $order->coupon_code_id = $discountCodeId;
            $order->coupon_code = $promoCode;
            $order->user_id = $user->id;
            $order->first_name = $request->first_name;
            $order->last_name = $request->last_name;
            $order->email = $request->email;
            $order->mobile = $request->mobile;
            $order->address = $request->address;
            $order->appartment = $request->appartment;
            $order->state = $request->state;
            $order->city = $request->city;
            $order->zip = $request->zip;
            $order->notes = $request->order_notes;
            $order->country_id = $request->country;
            $order->save();


        // Step 4 store order items in order table

            foreach (Cart::content() as $item){
                $orderItem = new OrderItem;
                $orderItem->product_id = $item->id;
                $orderItem->order_id = $order->id;
                $orderItem->name = $item->name;
                $orderItem->qty = $item->qty;
                $orderItem->price = $item->price;
                $orderItem->total = $item->price*$item->qty;
                $orderItem->save();
                
            // Product stock update functionality

                $productData = Product::find($item->id);
                if($productData->track_qty == 'Yes'){
    
                 $currentQty = $productData->qty;
                 $updatedQty = $currentQty - $item->qty;
                 $productData->Qty = $updatedQty;
                 $productData->save();
    
                } 
            
            }

            // send Order Email
            orderEmail($order->id);

            //session()->flash('success', 'You have successfully placed your order');
            Cart::destroy();

           // session()->forget('code');
            return response()->json([
                'message' => 'Order Saved Successfully',
                'orderId' => $order->id,
                'status' => true,
                'url'=>url('order-payment/'.$order->id),
                'mode'=>"paypal"
            ]);
        }else{
            
        }

    }

    public function thankyou($id){
        return view('front.thanks', [
            'id' => $id
        ]);
    }
    
    function orderPayment($id){
        $order=Order::where("payment_status","!=","paid")->find($id);
        if($order){
          //  dd($order);
            return view("front.payment.payment",compact("order"));
        }
        return abort(404);
    }
    
    function paypalPayment(Request $request,$id){
          
        
          $order=Order::where("payment_status","!=","paid")->find($id);
        if($order){
              if($request->st){
                if($request->st=="COMPLETED"){
                       $order=Order::find($id);
                       $order->payment_status="Paid";
                       $order->trans_id=$request->tx;
                       $order->save();
                       return redirect('thanks/'.$id);
                       
                      // "{{url('/thanks/')}}/"+response.orderId;
                }
            }
        }
        return abort(404);
    }

    public function getOrderSummary(Request $request){

        $subTotal = Cart::subtotal('2','.','');
        $discount = 0;
        $discountString = '';

         // Apply discount here

            if(session()->has('code')){
                $code = session()->get('code');
                
                if($code->type == 'percent'){
                    $discount = ($code->discount_amount/100)*$subTotal;
                }else{
                    $discount = $code->discount_amount;
                }
                $discountString = '<div class="mt-4" id="discount-response">
                <strong>'.session()->get('code')->code.'</strong>
                <a class="btn btn-sm btn-danger" id="remove-discount"> <i class="fa fa-times"></i> </a>
                </div>';
            }

   
        if($request->country_id > 0){

            $shippingInfo = ShippingCharge::where('country_id', $request->country_id)->first();
            
            $totalQty = 0;
            foreach(Cart::content() as $item){
                $totalQty += $item->qty;
            }

            if($shippingInfo != null){

                $shippingCharge =  $shippingInfo->amount;
                // per product shipping
                // $shippingCharge =  $totalQty*$shippingInfo->amount;
                $grandTotal = ($subTotal-$discount)+$shippingCharge;

                return response()->json([
                    'status' => true,
                    'grandTotal' => number_format($grandTotal,2),
                    'discount' => number_format($discount,2),
                    'discountString' => $discountString,
                    'shippingCharge' => number_format($shippingCharge,2),

                ]);
            }else{
                $shippingInfo = ShippingCharge::where('country_id', 'rest_of_world')->first();

                $shippingCharge =  $shippingInfo->amount;
                // per product shipping
                // $shippingCharge =  $totalQty*$shippingInfo->amount;

                $grandTotal = ($subTotal-$discount)+$shippingCharge;

                return response()->json([
                    'status' => true,
                    'grandTotal' => number_format($grandTotal,2),
                    'discount' => number_format($discount,2),
                    'discountString' => $discountString,
                    'shippingCharge' => number_format($shippingCharge,2),
                ]);
            }

        }else{
            return response()->json([
                'status' => true,
                'grandTotal' => number_format(($subTotal-$discount),2),
                'discount' =>  number_format($discount,2),
                'discountString' => $discountString,
                'shippingCharge' => number_format(0,2),

            ]);
        }
    }

    public function applyDiscount(Request $request){
        // dd($request->code);
        $code = DiscountCoupon::where('code', $request->code)->first();

        if($code == null){
            return response()->json([
                'status' => false,
                'message' => 'Invalid discount coupon code'
            ]);
        }

        // check if coupon start date is valid or not

        $now = Carbon::now();

        // echo $now->format('Y-m-d H:i:s');

        if($code->starts_at != ""){
            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $code->starts_at);

            if($now->lt($startDate)){
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid discount coupon'
    
                ]);
            }
        }
        if($code->expires_at != ""){
            $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $code->expires_at);
            
            if($now->gt($endDate)){
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid discount coupon'
    
                ]);
            }
        }

        // Coupon Max uses check
        if($code->max_uses > 0){  
             $couponUsed = Order::where('coupon_code_id', $code->id)->count();
            if($couponUsed >= $code->max_uses){
                return response()->json([
                    'status' => false,
                    'message' => 'This Coupon has already used...'

                ]);  
            }
        }

        //  Coupon Max uses user check

        if($code->max_uses_user > 0){
            $couponUsedByUser = Order::where(['coupon_code_id' => $code->id, 'user_id' => Auth::user()->id])->count();
            if($couponUsedByUser >= $code->max_uses_user){
                return response()->json([
                    'status' => false,
                    'message' => 'You can use only one time to this coupon'

                ]);  
            }
        }

        // Minimum amount condition check

        $subTotal = Cart::subTotal(2,'.','');

        if($code->min_amount > 0){

            if($subTotal < $code->min_amount){
                return response()->json([
                    'status' => false,
                    'message' => 'Your minimum amount must be $'.$code->min_amount. '.',

                ]);   
            }

        }

        session()->put('code', $code);
        return $this->getOrderSummary($request);
    }

    public function removeCoupon(Request $request){
        Session()->forget('code');
        return $this->getOrderSummary($request);
    }
}

