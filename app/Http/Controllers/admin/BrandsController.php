<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Brand;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;

class BrandsController extends Controller
{

    // index method

    public function index(Request $request){ 

     $brands = Brand::latest('id');

     if(!empty($request->get('keyword'))){
        $brands = $brands->where('brands.name', 'like', '%'.$request->get('keyword').'%');
        $brands = $brands->orwhere('brands.slug', 'like', '%'.$request->get('keyword').'%');
    }
     
     $brands = $brands->paginate(10);

     return view('admin.brands.list', compact('brands'));

    }

    // create method 
    public function create(){
        return view('admin.brands.create');
    }

    // store method

    public function store(Request $request){ 
        
       $validator = Validator::make($request->all(),[
            'name' => 'required',
            'slug' => 'required|unique:sub_categories',
        ]);

        if($validator->passes()){

            $brand = new Brand();
            $brand->name = $request->name;
            $brand->slug = $request->slug;
            $brand->description = $request->description;
            $brand->status = $request->status;

            $brand->save();

            // save image image here
            
        if(!empty($request->image_id)){
            $tempImage = TempImage::find($request->image_id);
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);

            $newImageName = $brand->id.'.'.$ext;
            $sPath = public_path().'/temp/'.$tempImage->name;
            $dPath = public_path().'/uploads/brands/'.$newImageName;
            File::copy($sPath, $dPath);

            // generate image thumb

            // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
            // $img = Image::make($sPath);
            // $img->resize(450,600);
            // $img->save($dPath);

            $brand->image = $newImageName;
            $brand->save();

            //  // delete old images
            //  File::delete(public_path().'upload/category/thumb/' .$oldImage);
            //  File::delete(public_path().'upload/category/' .$oldImage);


        }
        $request->session()->flash('success', 'Brand added successfully');
        return response([
            'status' => true,
            'message' => 'Brand added successfully',
        ]);

        }
        else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        } 
    }

    // brands edit method

    public function edit($id, Request $request){

        $brand = Brand::find($id);

        
    if(empty($brand)){
        $request->session()->flash('error', 'Records Not Found');
        return redirect()->route('brands.index');
    }
    

    $data['brand'] = $brand;

    return view('admin.brands.edit', $data);
    }


    // update method 


public function update($id, Request $request) {

    $brand = Brand::find($id);

    if(empty($brand)){
        $request->session()->flash('error', 'Records Not Found');
        return response()->json([
            'status' => false,
            'notFound' => true,
            'message' => 'Brands not found'

        ]);
        // return redirect()->route('sub-categories.index');
    }

    $validator = Validator::make($request->all(),[
        'name' => 'required',

        // later I'll work on it

        // 'slug' => 'required|unique:sub_categories',
        // 'slug' => 'required|unique:sub_categories,slug,'.$subCategory->id.',id ',
        // 'category' => 'required',
        'status' => 'required',
    ]);

    if ($validator->passes()){

        // $subCategory = new SubCategory();
        $brand->name = $request->name;
        $brand->slug = $request->slug;
        $brand->status = $request->status;
        $brand->save();


        // save image image here
            
        if(!empty($request->image_id)){
            $tempImage = TempImage::find($request->image_id);
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);

            $newImageName = $brand->id.'.'.$ext;
            $sPath = public_path().'/temp/'.$tempImage->name;
            $dPath = public_path().'/uploads/brands/'.$newImageName;
            File::copy($sPath, $dPath);

            // generate image thumb

            // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
            // $img = Image::make($sPath);
            // $img->resize(450,600);
            // $img->save($dPath);

            $brand->image = $newImageName;
            $brand->save();

            //  // delete old images
            //  File::delete(public_path().'upload/category/thumb/' .$oldImage);
            //  File::delete(public_path().'upload/category/' .$oldImage);


        }



        
        $request->session()->flash('success', 'Brands Updated successfully');
        return response([
            'status' => true,
            'message' => 'Brands Updated successfully',
        ]);
    }
    else{
        return response([
            'status' => false,
            'errors' => $validator->errors(),
        ]);
    }

}

// Brands Delete method

public function destroy($brandId, Request $request){


    $brand = Brand::find($brandId);
    if(empty($brandId)){
        // return redirect()->route('categories.index');
        $request->session()->flash('error', 'Brand Not Found');
        return response()->json([
            'status' => true,
            'message' => 'Brand not found',
        ]);
    }

    // delete categories file
    //  File::delete(public_path().'upload/category/thumb/' .$category->image);
    //  File::delete(public_path().'upload/category/' .$category->image);

     $brand->delete();

     $request->session()->flash('success', 'Brand Deleted Successfully');
     return response()->json([
        'status' => true,
        'message' => 'Brand deleted successfully'
    ]);
}



}


