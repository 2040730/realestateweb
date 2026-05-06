<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductImage;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;
// use Intervention\Image\Facades\Image;

class ProductImageController extends Controller
{
    public function update(Request $request){

        $image = $request->image;
       // dd($image);
        $ext = $image->getClientOriginalExtension();
        $sourcePath = $image->getPathName();

        
        $productImage = new ProductImage();
        $productImage->product_id = $request->product_id;
     
        $imageName = $request->product_id.'-'.$productImage->id.'-'.time().'.'.$ext;
        $productImage->image = $imageName;
   

        $image->move(public_path().'/uploads/products', $imageName);




                    $productImage->save();



                    return response()->json([
                        'status' => true,
                        'image_id' => $productImage->id,
                        'ImagePath1' => asset('uploads/products/' .$productImage->image),
                        'ImagePath' => asset('uploads/products/' .$productImage->image),
                        'message' => 'Image Saved Successfully',
                    ]);
    }

    // destroy method

    public function destroy(Request $request){

        $productImage = ProductImage::find($request->id);

        if(empty($productImage)){
            return response()->josn([
                'status' => false,
                'message' => 'Image not found',
            ]);
        }

        // Delete Images From Folder

        File::delete(public_path('uploads/products/' .$productImage->image));

        $productImage->delete();

        return response()->json([
            'status' => true,
            'message' => 'Image Deleted Successfully',
        ]);
    }
}

// discount coupens apply
