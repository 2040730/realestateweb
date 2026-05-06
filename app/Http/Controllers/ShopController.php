<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Stone;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Validator;
use App\Models\ProductRating;
use App\Models\TempImage;


class ShopController extends Controller
{
    public function index(Request $request, $categorySlug = null, $subCategorySlug = null){

        $categorySelected = '';
        $subCategorySelected = '';
        $stonesArray = [];
        $brandsArray = [];

        if(!empty($request->get('brand'))){
            $brandsArray = explode(',', $request->get('brand'));
        }
        if(!empty($request->get('stone'))){
            $stonesArray = explode(',', $request->get('stone'));
        }


        $categories = Category::orderBy('name', 'ASC')->with('sub_category')->where('status', 1)->get();
        $brands = Brand::orderBy('name', 'ASC')->where('status', 1)->get();
        $stones = Stone::orderBy('name', 'ASC')->where('status', 1)->get();
        

        $products = Product::where('status', 1);

        // Apply Filters Here

        if(!empty($categorySlug)){
            $category = Category::where('slug', $categorySlug)->first();
            $products = $products->where('category_id', $category->id);
            $categorySelected = $category->id;
        }
        if(!empty($subCategorySlug)){
            $subCategory = SubCategory::where('slug', $subCategorySlug)->first();
            $products = $products->where('sub_category_id', $subCategory->id);
            $subCategorySelected = $subCategory->id;
        }
        if(!empty($request->get('brand'))){
            $brandsArray = explode(',', $request->get('brand'));
           $products = $products->whereIn('brand_id', $brandsArray); 
        }
        if(!empty($request->get('stone'))){
            $stonesArray = explode(',', $request->get('stone'));
           $products = $products->whereIn('stone_id', $stonesArray); 
        }

        if($request->get('price_max') != '' && $request->get('price_min') != ''  ){

            if($request->get('price_max') ==1000){
                $products = $products->whereBetween('price', [intval($request->get('price_min')), 100000]);
            }else{
                $products = $products->whereBetween('price', [intval($request->get('price_min')), 
                intval($request->get('price_max'))]);      
            }
        }

        // $products = Product::orderBy('title', 'DESC')->where('status', 1)->get();
        if($request->get('sort') != ''){
            if($request->get('sort') == 'latest'){ 
                $products = $products->orderBy('id', 'DESC');
            }else if($request->get('sort') == 'price_asc'){
                $products = $products->orderBy('price', 'ASC');
            }else {
                $products = $products->orderBy('price', 'DESC');
            }
            if($request->get('sort') == 'best-seller'){
                $products = Product::where('is_featured', 'Yes')->where('status', 1);
            }
            if($request->get('sort') == 'sold-out'){
                $products = Product::where('qty', 0)->where('status', 1);
            }

        }else{
            $products = $products->orderBy('id', 'DESC');
        }
        $products = $products->paginate(100);

        $data['categories'] = $categories;
        $data['brands'] = $brands;
        $data['stones'] = $stones;
        $data['products'] = $products;
        $data['categorySelected'] = $categorySelected;
        $data['subCategorySelected'] = $subCategorySelected;
        $data['brandsArray'] = $brandsArray;
        $data['stonesArray'] =  $stonesArray;
        $data['priceMax'] = (intval($request->get('price_max')) == 0) ? 1000:$request->get('price_max');
        $data['priceMin'] = intval($request->get('price_min'));
        $data['sort'] = ($request->get('sort'));
        return view('front.shop', $data);
    }

    // Product detail page functionality code start from here

    public function product($slug){
        // echo $slug;

        $stones = Stone::orderBy('name', 'ASC')->where('status', 1)->get();
        $product = Product::where('slug', $slug)->with('product_images')->first();
        if($product == null){
            abort(404);
        }

        // fetch related products from database

        $relatedProducts = [];
        if($product->related_products != ''){
            $productArray = explode(',',$product->related_products);
            $relatedProducts = Product::whereIn('id', $productArray)->where('status', 1)->get();                    
        }
        $featuredProducts = Product::where('is_featured', 'Yes')->where('status', 1)->get(); 

        $data['product'] = $product;
        $data['stones'] = $stones;
        $data['relatedProducts'] = $relatedProducts;
        $data['featuredProducts'] = $featuredProducts;
        
        return view('front.product', $data);
    }


    
    public function saveRating($id, Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required',
            'comment' => 'required',
            'rating' => 'required',

        ]);

        if($validator->fails()){
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
        
       $count = ProductRating::where('email', $request->email)->count();
       if($count > 0){

        session()->flash('error', ' You already rated this product');
        return response()->json([
            'status' => true,
        ]);
       }

        $productRating = new ProductRating;
        $productRating->product_id = $id;
        $productRating->username = $request->name;
        $productRating->email = $request->email;
        $productRating->subject = $request->subject;
        $productRating->comment = $request->comment;
        $productRating->rating = $request->rating;
        $productRating->status = 0;
        $productRating->save();

        // image save here 

        if ($request->file('image')) {
            $imagePath = $request->file('image')->store('images', 'uploads/ratings');

            // Optionally, save the image path to the database
            // Image::create(['path' => $imagePath]);

            return back()->with('success', 'Image uploaded successfully.');
        }
        $productRating->save();
        session()->flash('success', 'Thanks for your feedback, Your insights are much appreciated.');

        return response()->json([
            'status' => true,
            'message' => 'Thanks for your feedback, Your insights are much appreciated.',
        ]);
           
    }
}