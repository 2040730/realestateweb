<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;
// use Image;

class CategoryController extends Controller
{


    public function index(Request $request){
        $categories = Category::latest();

        if(!empty($request->get('keyword'))){
            $categories = $categories->where('name', 'like', '%'.$request->get('keyword').'%');
            $categories = $categories->orwhere('code', 'like', '%'.$request->get('keyword').'%');

        }
        $categories = $categories->paginate(10);
        return view('admin.category.list', compact('categories'));
    }

    // create opertion


    public function create(){
        return view('admin.category.create');
    }

    // Store opertion

    public function store(Request $request){

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'slug' => 'required | unique:categories',
        ]);

        if($validator->passes()){

            $category = new Category();
            $category->name = $request->name;
            $category->slug = $request->slug;
            $category->status = $request->status;
            $category->showHome = $request->showHome;
            $category->save();

            $oldImage = $category->image;

            // save image image here
            
            if(!empty($request->image_id)){
                $tempImage = TempImage::find($request->image_id);
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);

                $newImageName = $category->id.'-'.time().'.'.$ext;
                $sPath = public_path().'/temp/'.$tempImage->name;
                $dPath = public_path().'/uploads/category/'.$newImageName;
                File::copy($sPath, $dPath);

                // generate image thumb
                // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
                // $img = Image::make($sPath);
                // $img->resize(450,600);
                // $img->save($dPath);

                $category->image = $newImageName;
                $category->save();

            }

            $request->session()->flash('success','Category added successfully');

            return response()->json([
                'status' => true,
                'message' => 'Category added successfully'
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
        
    }

    // Edit Opertion

    public function edit($categoryId, Request $request) {
        $category = Category::find($categoryId);
        if(empty($category)){
            return redirect()->route('categories.index');
        }
        return view('admin.category.edit', compact('category'));      
    }

    // update operation


    public function update($categoryId, Request $request){

        $category = Category::find($categoryId);

        if(empty($category)){
            return response()->json([
                'status' => false, 
                'notFound' => true,
                'message' => 'category not found'
            ]);
        }


        $validator = Validator::make($request->all(),[
            'name' => 'required',

            // later I'll do on the unique slug 
            // 'slug' => 'required | unique:categories',
            // 'slug' => 'required|unique:categories,slug,'.$category->id.',id ',

        ]);

        if($validator->passes()){

            $category->name = $request->name;
            $category->slug = $request->slug;
            $category->status = $request->status;
            $category->showHome = $request->showHome;
            $category->save();

            // save image image here
            
            if(!empty($request->image_id)){
                $tempImage = TempImage::find($request->image_id);
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);

                $newImageName = $category->id.'.'.$ext;
                $sPath = public_path().'/temp/'.$tempImage->name;
                $dPath = public_path().'/uploads/category/'.$newImageName;
                File::copy($sPath, $dPath);

                // generate image thumb

                // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
                // $img = Image::make($sPath);
                // $img->resize(450,600);
                // $img->save($dPath);

                $category->image = $newImageName;
                $category->save();

                //  // delete old images
                //  File::delete(public_path().'upload/category/thumb/' .$oldImage);
                //  File::delete(public_path().'upload/category/' .$oldImage);
            }
            $request->session()->flash('success','Category details updated successfully....');

            return response()->json([
                'status' => true,
                'message' => 'Category details updated successfully....'
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
   
    }

    // delete Operation 

    public function destroy($categoryId, Request $request){

        $category = Category::find($categoryId);

        $category = Category::find($categoryId);
        if(empty($categoryId)){
            // return redirect()->route('categories.index');
            $request->session()->flash('error', 'Category Not Found');
            return response()->json([
                'status' => true,
                'message' => 'Category not found',
            ]);
        }

         // delete categories file
         File::delete(public_path().'upload/category/thumb/' .$category->image);
         File::delete(public_path().'upload/category/' .$category->image);

         $category->delete();

         $request->session()->flash('success', 'Category Deleted Successfully');
         return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}
