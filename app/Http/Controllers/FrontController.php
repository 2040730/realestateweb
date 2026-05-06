<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Stone;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;


class FrontController extends Controller
{ 
  public function index(){

    $products = Product::where('status', 1)
    ->where('showHome','Yes')
    ->take(8)->get();
    $data['Products'] = $products;

    $products = Product::where('is_featured', 'Yes')->where('status', 1)->take(8)->get();
    $data['featuredProducts'] = $products;

    return view('front.home', $data);
  }

  public function addToWishlist(Request $request){

    session(['url.intended' => url()->previous()]);
    if(Auth::Check()==false){
      return response()->json([
        'status' => false
      ]);
    }

    $product = Product::where('id', $request->id)->first();

    if($product == null){
      return response()->json([
        'status' => true,
        'message' => '<div class="alert alert-danger"> Product Not Found </div> '
      ]);
    }

    Wishlist::updateOrCreate(
      [
        'user_id' => Auth::user()->id,
        'product_id' => $request->id,
      ],
      [
        'user_id' => Auth::user()->id,
        'product_id' => $request->id,
      ]

    );

    // $wishlist = new Wishlist;
    // $wishlist->user_id = Auth::user()->id;
    // $wishlist->product_id = $request->id;
    // $wishlist->save();

    return response()->json([
      'status' => true,
      'message' => '<div class="alert alert-success"><strong> "'.$product->title.'" </strong> added in the wishlist successfully.. </div> '
    ]);
    
  }


  public function about(){
    return view('front.about');
  }
  public function submit_response(){
    return view('front.submit-response');
  }


  public function blogs(){
    return view('front.blogs');
  }

  public function blogdetail(){
    return view('front.blogdetail');
  }

  public function terms(){
    return view('front.terms');
  }

  public function director(){
    return view('front.director');
  }
  public function collection(){
    return view('front.collection');
  }
  public function faq(){
    return view('front.faqs');
  }
  public function contact(){
    return view('front.contact-us');
  }
  public function privacy(){
    return view('front.privacy-policy');
  }
  public function   gemstone(){

    $stones = Stone::latest('id');
    $stones = $stones->get();


    return view('front.gemstone', compact('stones'));
  }

}




