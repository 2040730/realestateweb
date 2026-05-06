<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;



class SubCategoryController extends Controller
{

// ===== Subcategory index method =====


    public function index(Request $request){
     $subCategories = SubCategory::select('sub_categories.*', 'categories.name as categoryName')->latest('sub_categories.id')->leftjoin('categories','categories.id','sub_categories.category_id');

        // $subCategories = SubCategory::select('sub_categories.*', 'categories.name as categoryName')->latest('sub_categories.id')
        // ->leftjoin('sub_categories', 'sub_categories.id', 'sub_categories.category_id');


        if(!empty($request->get('keyword'))){
            $subCategories = $subCategories->where('sub_categories.name', 'like', '%'.$request->get('keyword').'%');
            $subCategories = $subCategories->orwhere('categories.name', 'like', '%'.$request->get('keyword').'%');
            $subCategories = $subCategories->orwhere('sub_categories.slug', 'like', '%'.$request->get('keyword').'%');

        }
        $subCategories = $subCategories->paginate(10);
        return view('admin.sub_category.list', compact('subCategories'));
    }

// ====== subcategory create method ======


    public function create() {
        $categories = Category::orderBy('name', 'ASC')->get();
        $data['categories'] = $categories;
        return view('admin.sub_category.create', $data);
    }

// ===== subcategory store method ====

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'slug' => 'required|unique:sub_categories',
            'category' => 'required',
            'status' => 'required',
        ]);

        if ($validator->passes()){

            $subCategory = new SubCategory();
            $subCategory->name = $request->name;
            $subCategory->slug = $request->slug;
            $subCategory->status = $request->status;
            $subCategory->showHome = $request->showHome;
            $subCategory->category_id = $request->category;
            $subCategory->save();

             // save image image here
            
             if(!empty($request->image_id)){
                $tempImage = TempImage::find($request->image_id);
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);

                $newImageName = $subCategory->id.'-'.time().'.'.$ext;
                $sPath = public_path().'/temp/'.$tempImage->name;
                $dPath = public_path().'/uploads/subcategory/'.$newImageName;
                File::copy($sPath, $dPath);

                // generate image thumb

                // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
                // $img = Image::make($sPath);
                // $img->resize(450,600);
                // $img->save($dPath);

                $subCategory->image = $newImageName;
                $subCategory->save();

               

            }

            $request->session()->flash('success', 'Sub Category created successfully');
            return response([
                'status' => true,
                'message' => 'Sub Category created successfully',
            ]);
        }
        else{
            return response([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }


    }

// ===== subcategory edit method ====


public function edit($id, Request $request) { 
    
    $subCategory = SubCategory::find($id);
    if(empty($subCategory)){
        $request->session()->flash('error', 'Records Not Found');
        return redirect()->route('sub-categories.index');
    }
    

    $categories = Category::orderBy('name', 'ASC')->get();
    $data['categories'] = $categories;
 $data['subCategory'] = $subCategory;
    return view('admin.sub_category.edit', $data);
}

// update method 


public function update($id, Request $request) {

    $subCategory = SubCategory::find($id);

    if(empty($subCategory)){
        $request->session()->flash('error', 'Records Not Found');
        return response()->json([
            'status' => false,
            'notFound' => true,
            'message' => 'Sub Category not found'

        ]);
        // return redirect()->route('sub-categories.index');
    }

    $validator = Validator::make($request->all(),[
        'name' => 'required',

        // later I'll work on it

        // 'slug' => 'required|unique:sub_categories',
        // 'slug' => 'required|unique:sub_categories,slug,'.$subCategory->id.',id ',
        'category' => 'required',
        'status' => 'required',
    ]);

    if ($validator->passes()){

        // $subCategory = new SubCategory();
        $subCategory->name = $request->name;
        $subCategory->slug = $request->slug;
        $subCategory->status = $request->status;
        $subCategory->showHome = $request->showHome;
        $subCategory->category_id = $request->category;
        $subCategory->save();


        // save image image here
            
        if(!empty($request->image_id)){
            $tempImage = TempImage::find($request->image_id);
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);

            $newImageName = $subCategory->id.'.'.$ext;
            $sPath = public_path().'/temp/'.$tempImage->name;
            $dPath = public_path().'/uploads/subcategory/'.$newImageName;
            File::copy($sPath, $dPath);

            // generate image thumb

            // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
            // $img = Image::make($sPath);
            // $img->resize(450,600);
            // $img->save($dPath);

            $subCategory->image = $newImageName;
            $subCategory->save();

            //  // delete old images
            //  File::delete(public_path().'upload/category/thumb/' .$oldImage);
            //  File::delete(public_path().'upload/category/' .$oldImage);


        }



        
        $request->session()->flash('success', 'Sub Category Details Updated successfully.....');
        return response([
            'status' => true,
            'message' => 'Sub Category Details Updated successfully.....',
        ]);
    }
    else{
        return response([
            'status' => false,
            'errors' => $validator->errors(),
        ]);
    }

}


// destroy method


public function destroy($subCategoryId, Request $request){

    // $subCategory = subCategory::find($subCategoryId);

    $subCategory = subCategory::find($subCategoryId);
    if(empty($subCategoryId)){
        // return redirect()->route('categories.index');
        $request->session()->flash('error', 'SubCategory Not Found');
        return response()->json([
            'status' => true,
            'message' => 'SubCategory not found',
        ]);
    }

    // delete categories file
    //  File::delete(public_path().'upload/category/thumb/' .$category->image);
    //  File::delete(public_path().'upload/category/' .$category->image);

     $subCategory->delete();

     $request->session()->flash('success', 'SubCategory Deleted Successfully');
     return response()->json([
        'status' => true,
        'message' => 'SubCategory deleted successfully'
    ]);
}

}


