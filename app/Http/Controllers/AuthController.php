<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Order;
use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\Wishlist;
use App\Models\OrderItem;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function login(){
        return view('front.account.login');
    }

    public function register(){

        return view('front.account.register');

    }

    public function processRegister(Request $request){

        $validator = Validator::make($request->all(),[

            'name' => 'required|min:3',
            'phone' => 'required|min:10|max:13',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:5|confirmed',
            
        ]);

        if($validator->passes()){

            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            // dd(Hash::make($request->password));
            $user->save();

            session()->flash('success', 'You have been registered successfully');

            return response()->json([
                'status' => true,
            ]);

        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function authenticate(Request $request){

        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if($validator->passes()) {

            if (Auth::attempt(['email' => $request->email, 'password' => $request->password],$request->get('remember'))){

                if (session()->has('url.intended')){
                return redirect(session()->get('url.intended'));
                }
                
                return redirect()->route('account.profile');
            } 
            else{
                return redirect()->route('account.login')
                ->withInput($request->only('email'))
                ->with('error', 'Either email/password is incorrect.');
            }

        } 
        else{
            return redirect()->route('account.login')
            ->withErrors($validator)
            ->withInput($request->only('email'));
        }

    }

    public function profile(){ 
        $userId = Auth::user()->id;
        $address = CustomerAddress::where('id', $userId)->first();
        $countries = Country::orderBy('name','ASC')->get();
        $user = User::where('id', $userId)->first();
        return view('front.account.profile',[
            'user' => $user,
            'countries' => $countries,
            'address' => $address
        ]);
    }

    // update the user profile data

    public function updateProfile(Request $request){

        $userId = Auth::user()->id;
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$userId.',id',
            'phone' => 'required',
        ]);

        if($validator->passes()){

            $user = User::find($userId);

            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->save();

            session()->flash('success', 'Profile Updated Successfully');
            return response()->json([
                'status' => true,
                'message' => 'Profile Updated Successfully...'
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    // logout Functionality
    public function logout(){
        Auth::logout();
        return redirect()->route('account.login')
        ->with('success', 'You have been successfully logged out');
    }

    public function orders(){
        
        $user = Auth::user();

       $orders = Order::where('user_id', $user->id)->orderBy('created_at', 'DESC')->get();

       $data['orders'] = $orders;

        return view('front.account.order', $data);
    }

    public function orderDetail($id){

        $data = [];
        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->where('id', $id)->first();
        $data['order'] = $order;

       $orderItems = OrderItem::where('order_id', $id)->get();
       $data['orderItems'] = $orderItems;

       $orderItemsCount = OrderItem::where('order_id', $id)->count();
       $data['orderItemsCount'] = $orderItemsCount;
        return view('front.account.order-detail', $data);
    }

    public function wishlist(){
        $wishlists = Wishlist::where('user_id', Auth::user()->id)->with('product')->get();
        $data = [];
        $data['wishlists'] = $wishlists;

        return view('front.account.wishlist', $data);
    } 

    public function removeProductFromWishlist(Request $request){
        $wishlist = Wishlist::where('user_id', Auth::user()->id)->where('product_id', $request->id)->first();

        if($wishlist == null){

            session()->flash('error', 'Product already removed');
            return response()->json([
                'status' => true,
                'message' => 'Product Not Found'
            ]);
        }else{
            Wishlist::where('user_id', Auth::user()->id)->where('product_id', $request->id)->delete();

            session()->flash('success', 'Product removed successfully');
            return response()->json([
                'status' => true,
                'message' => 'Product Not Found'
            ]);
        }
    }
}


