<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Stone;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;

class StoneController extends Controller
{

    
    // index method

    public function index(Request $request){ 

        $stones = Stone::latest('id');
   
        if(!empty($request->get('keyword'))){
           $stones = $stones->where('stones.name', 'like', '%'.$request->get('keyword').'%');
           $stones = $stones->orwhere('stones.slug', 'like', '%'.$request->get('keyword').'%');
       }

       $stones = $stones->paginate(10);

       return view('admin.stones.list', compact('stones'));
  
    }   

        // create method 
        public function create(){
            return view('admin.stones.create');
        }
    

        // store method

    public function store(Request $request){ 
        
        $validator = Validator::make($request->all(),[
             'name' => 'required',
             'slug' => 'required|unique:stones',
         ]);
 
         if($validator->passes()){
 
             $stone = new Stone();
             $stone->name = $request->name;
             $stone->slug = $request->slug;
             $stone->description = $request->description;
             $stone->showHome = $request->showHome;
             $stone->status = $request->status;
 
             $stone->save();
 
             // save image image here
             
         if(!empty($request->image_id)){
             $tempImage = TempImage::find($request->image_id);
             $extArray = explode('.', $tempImage->name);
             $ext = last($extArray);
 
             $newImageName = $stone->id.'.'.$ext;
             $sPath = public_path().'/temp/'.$tempImage->name;
             $dPath = public_path().'/uploads/stones/'.$newImageName;
             File::copy($sPath, $dPath);
 
             // generate image thumb
 
             // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
             // $img = Image::make($sPath);
             // $img->resize(450,600);
             // $img->save($dPath);
 
             $stone->image = $newImageName;
             $stone->save();
 
             //  // delete old images
             //  File::delete(public_path().'upload/category/thumb/' .$oldImage);
             //  File::delete(public_path().'upload/category/' .$oldImage);
 
 
         }
         $request->session()->flash('success', 'Stone added successfully');
         return response([
             'status' => true,
             'message' => 'Stone added successfully',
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

        $stone = Stone::find($id);

        
    if(empty($stone)){
        $request->session()->flash('error', 'Records Not Found');
        return redirect()->route('stones.index');
    }
    

    $data['stone'] = $stone;

    return view('admin.stones.edit', $data);
    }



    // stones update method 

public function update($id, Request $request) {

    $stone = Stone::find($id);

    if(empty($stone)){
        $request->session()->flash('error', 'Records Not Found');
        return response()->json([
            'status' => false,
            'notFound' => true,
            'message' => 'Stones not found'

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

        $stone->name = $request->name;
        $stone->slug = $request->slug;
        $stone->description = $request->description;
        $stone->status = $request->status;
        $stone->showHome = $request->showHome;
        $stone->save();


        // save image image here
            
        if(!empty($request->image_id)){
            $tempImage = TempImage::find($request->image_id);
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);

            $newImageName = $stone->id.'.'.$ext;
            $sPath = public_path().'/temp/'.$tempImage->name;
            $dPath = public_path().'/uploads/stones/'.$newImageName;
            File::copy($sPath, $dPath);

            // generate image thumb

            // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
            // $img = Image::make($sPath);
            // $img->resize(450,600);
            // $img->save($dPath);

            $stone->image = $newImageName;
            $stone->save();

            //  // delete old images
            //  File::delete(public_path().'upload/category/thumb/' .$oldImage);
            //  File::delete(public_path().'upload/category/' .$oldImage);


        }



        
        $request->session()->flash('success', 'Stones Details Updated successfully');
        return response([
            'status' => true,
            'message' => 'Stones Updated successfully',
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

public function destroy($stoneId, Request $request){


    $stone = Stone::find($stoneId);
    if(empty($stoneId)){
        // return redirect()->route('categories.index');
        $request->session()->flash('error', 'Stone Not Found');
        return response()->json([
            'status' => true,
            'message' => 'Stone not found',
        ]);
    }

    // delete categories file
    //  File::delete(public_path().'upload/category/thumb/' .$category->image);
    //  File::delete(public_path().'upload/category/' .$category->image);

     $stone->delete();

     $request->session()->flash('success', 'Stone Deleted Successfully');
     return response()->json([
        'status' => true,
        'message' => 'Brand deleted successfully'
    ]);
}


}
