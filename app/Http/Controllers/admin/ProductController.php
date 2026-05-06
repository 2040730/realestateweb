<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\TempImage;
use App\Models\ProductImage;
use App\Models\Brand;
use App\Models\Stone;
use App\Models\Product;
use Illuminate\Support\Facades\File;

// use Image;


class ProductController extends Controller
{
    // Product index method

    public function index(Request $request){

        $products = Product::latest('id')->with('product_images');

        if($request->get('keyword') != ""){
            $products = $products->where('title', 'like', '%' .$request->keyword. '%');
            $products = $products->orWhere('sku', 'like', '%' .$request->keyword. '%');

        }

        $products = $products->paginate(10);
        $data['products'] = $products;
        return view('admin.products.list', $data );
    
    }

    //Product create method

    public function create(){
        $data = [];
        $categories = Category::orderBy('name', 'ASc')->get();
        $brands = Brand::orderBy('name', 'ASc')->get();
        $stones = Stone::orderBy('name', 'ASc')->get();
        $data['categories'] = $categories;
        $data['brands'] = $brands;
        $data['stones'] = $stones;


        return view('admin.products.create', $data );
    }

    // Product Store method
    
    public function store(Request $request){

       $rules = [
            'title' =>'required',
            'slug' => 'required | unique:products',
            'price' => 'required|numeric',
            'sku' => 'required',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|numeric',
            'is_featured' => 'required|in:Yes,No',

        ];

        if(!empty($request->track_qty) && $request->track_qty == 'Yes' ){
            $rules['qty'] = 'required|numeric';
        }

        $validator = Validator::make($request->all(), $rules);
        if($validator->passes()){

            $product = new Product;
            $product->title = $request->title;
            $product->slug = $request->slug;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price; 
            $product->sku = $request->sku;
            $product->barcode = $request->barcode;
            $product->track_qty = $request->track_qty;
            $product->qty = $request->qty;
            $product->location = $request->location;
            $product->developer = $request->developer;
            $product->disclaimer = $request->disclaimer;
            $product->status = $request->status;
            $product->category_id = $request->category;
            $product->sub_category_id = $request->sub_category;
            $product->brand_id = $request->brand;
            $product->stone_id = $request->stone;
            $product->is_featured = $request->is_featured;
            $product->color = $request->color;
            $product->offer = $request->offer;
            $product->material = $request->material;
            $product->occasion = $request->occasion;
            $product->shipping_returns = $request->shipping_returns;
            $product->short_description = $request->short_description;
            $product->related_products = (!empty($request->related_products)) ? implode(',',$request->related_products) : '';
            $product->showHome = $request->showHome;
            $product->save();

            // gallery images save here

            if(!empty ($request->image_array)) {
                foreach($request->image_array as $key => $temp_image_id){

                    $tempImageInfo = TempImage::find($temp_image_id);
                    $extArray = explode('.', $tempImageInfo->name);
                    $ext = last($extArray);

                    $productImage = new ProductImage();
                    $productImage->product_id = $product->id;
                    $productImage->image = 'NULL';
                    $productImage->save();

                    $imageName = $product->id.'-'.$productImage->id.'-'.time().'.'.$ext;
                    $sPath = public_path().'/temp/'.$tempImageInfo->name;
                    $dPath = public_path().'/uploads/products/'.$imageName;
                    File::copy($sPath, $dPath);

                    $productImage->image = $imageName;
                    $productImage->save();
                    // Generate product thumbnails

                    // // large image

                    // $sourcePath = public_path().'/temp/'.$tempImageInfo->name;
                    // $destPath = public_path().'/uploads/products/large'.$tempImageInfo->name;
                    // $image = Image::make($sourcePath);
                    // $image->resize(1400, null, function ($constraint){
                    //     $constraint->aspectRatio();
                    // });

                    // $image->save($destPath);

                    // // small images

                    // $destPath = public_path().'/uploads/products/small'.$tempImageInfo->name;
                    // $image = Image::make($sourcePath);
                    // $image->fit(300, 300);
                    // $image->save($destPath);

                }
            }
            $request->session()->flash('success','Product added successfully');

            return response()->json([
                'status' => true,
                'message' => 'Product Added Successfully'
            ]);
        }
        else{
            return response()->json([
                'status' => false,
                'Message' => $validator->errors(),
            ]);
        }
    }


    // edit method

    public function edit($id, Request $request){

        $product = Product::find($id);

        if(empty($product)){
            return redirect()->route('products.index')->with('error', 'Product Not Found');
        }

        // fetch related products from database

        $relatedProducts = [];
        if($product->related_products != ''){
            $productArray = explode(',',$product->related_products);
            $relatedProducts = Product::whereIn('id', $productArray)->with('product_images')->get();
        }


        // Fetch product Images

        $productImages = ProductImage::where('product_id', $product->id)->get();


        $subCategories = SubCategory::where('category_id', $product->category_id)->get();

        $data = [];
        $categories = Category::orderBy('name', 'ASc')->get();
        $brands = Brand::orderBy('name', 'ASc')->get();
        $stones = Stone::orderBy('name', 'ASc')->get();
        $data['categories'] = $categories;
        $data['brands'] = $brands;
        $data['stones'] = $stones;
        $data['product'] = $product;
        $data['subCategories'] = $subCategories;
        $data['productImages'] = $productImages;
        $data['relatedProducts'] = $relatedProducts;
        return view('admin.products.edit', $data );
    }
    
    public function update($id, Request $request){

        $product = Product::find($id);

        $rules = [
            'title' =>'required',
            // 'slug' => 'required | unique:products',
            'price' => 'required|numeric',
            // 'sku' => 'required|numeric',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|numeric',
            'is_featured' => 'required|in:Yes,No',

        ];

        if(!empty($request->track_qty) && $request->track_qty == 'Yes' ){
            $rules['qty'] = 'required|numeric';
        }

        $validator = Validator::make($request->all(), $rules);
        if($validator->passes()){

            $product->title = $request->title;
            $product->slug = $request->slug;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price; 
            $product->sku = $request->sku;
            $product->barcode = $request->barcode;
            $product->track_qty = $request->track_qty;
            $product->qty = $request->qty;
            $product->location = $request->location;
            $product->developer = $request->developer;
            $product->disclaimer = $request->disclaimer;
            $product->status = $request->status;
            $product->category_id = $request->category;
            $product->sub_category_id = $request->sub_category;
            $product->brand_id = $request->brand;
            $product->stone_id = $request->stone;
            $product->is_featured = $request->is_featured;
            $product->color = $request->color;
            $product->offer = $request->offer;
            $product->material = $request->material;
            $product->occasion = $request->occasion;
            $product->shipping_returns = $request->shipping_returns;
            $product->short_description = $request->short_description;
            $product->related_products = (!empty($request->related_products)) ? implode(',',$request->related_products) : '';
            $product->showHome = $request->showHome;
            $product->save();

            // gallery images save here
           
            $request->session()->flash('success','Product details updated successfully');

            return response()->json([
                'status' => true,
                'message' => 'Product details updated Successfully'
            ]);
        }
        else{
            return response()->json([
                'status' => false,
                'Message' => $validator->errors(),
            ]);
        }
    }


    // products destroy method


    public function destroy($id, Request $request){
        $product = Product::find($id);

        if(empty($product)){
            $request->session()->flash('error', 'Product not found');

            return resposnse()->json([
                'status' => false,
                'notFound' => true,
            ]);
        }
        

        $productImages = ProductImage::where('product_id', $id)->get();

        if(!empty($productImages)){
            foreach ($productImages as $productImage){
                File::delete(public_path('uploads/products/' .$productImage->image));
            }

            // ProductImage::where('product_id', $id)-delete();
        }

        $product->delete();

        $request->session()->flash('success', 'Product Deleted Successfully....');
        return response()->json([
            'status' =>true,
            'message' => 'Product Deleted Successfully', 
        ]);

    }

    public function getProducts(Request $request){

        $teamProduct = [];
        if($request->term != ""){
            $products = Product::where('title','like','%'.$request->term.'%')->get();

            if($products != null){
                foreach($products as $product){
                    $teamProduct[] = array('id' => $product->id, 'text' => $product->title);
                }
            }
        }



        return response()->json([
            'tags' => $teamProduct,
            'status' => true
        ]);
    }
}



