<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Blog;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{

    // blog listing operation

    public function index(Request $request){
        $blogs = Blog::latest();

        if(!empty($request->get('keyword'))){
            $blogs = $blogs->where('name', 'like', '%'.$request->get('keyword').'%');
            $blogs = $blogs->orwhere('code', 'like', '%'.$request->get('keyword').'%');

        }
        $blogs = $blogs->paginate(10);
        return view('admin.blogs.list', compact('blogs'));
    }


    // create opertion


    public function create(){
        return view('admin.blogs.create');
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'slug' => 'required | unique:blogs',
        ]);

        if($validator->passes()){


            $blog = new Blog();
            $blog->name = $request->name;
            $blog->slug = $request->slug;
            $blog->status = $request->status;
            $blog->heading = $request->heading;
            $blog->short_description = $request->short_description;
            $blog->long_description = $request->long_description;
            $blog->save();

            $oldImage = $blog->image;

            // save image image here
            
            if(!empty($request->image_id)){
                $tempImage = TempImage::find($request->image_id);
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);

                $newImageName = $blog->id.'-'.time().'.'.$ext;
                $sPath = public_path().'/temp/'.$tempImage->name;
                $dPath = public_path().'/uploads/blogs/'.$newImageName;
                File::copy($sPath, $dPath);

                // generate image thumb
                // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
                // $img = Image::make($sPath);
                // $img->resize(450,600);
                // $img->save($dPath);

                $blog->image = $newImageName;
                $blog->save();

            }

            $request->session()->flash('success','Blog added successfully');

            return response()->json([
                'status' => true,
                'message' => 'Blog added successfully'
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }



    
    // Edit Opertion

    public function edit($blogId, Request $request) {
        $blog = Blog::find($blogId);
        if(empty($blog)){
            return redirect()->route('blogs.index');
        }
        return view('admin.blogs.edit', compact('blog'));      
    }

    // update operation


    public function update($blogId, Request $request){

        $blog = Blog::find($blogId);

        if(empty($blog)){
            return response()->json([
                'status' => false, 
                'notFound' => true,
                'message' => 'blog not found'
            ]);
        }


        $validator = Validator::make($request->all(),[
            'name' => 'required',

            // later I'll do on the unique slug 
            // 'slug' => 'required | unique:categories',
            // 'slug' => 'required|unique:categories,slug,'.$category->id.',id ',

        ]);

        if($validator->passes()){

            $blog->name = $request->name;
            $blog->slug = $request->slug;
            $blog->status = $request->status;
            $blog->heading = $request->heading;
            $blog->short_description = $request->short_description;
            $blog->long_description = $request->long_description;
            $blog->save();

            $oldImage = $blog->image;

            // save image image here
            
            if(!empty($request->image_id)){
                $tempImage = TempImage::find($request->image_id);
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);

                $newImageName = $blog->id.'-'.time().'.'.$ext;
                $sPath = public_path().'/temp/'.$tempImage->name;
                $dPath = public_path().'/uploads/blogs/'.$newImageName;
                File::copy($sPath, $dPath);

                // generate image thumb
                // $dPath = public_path().'/uploads/category/thumb' .$newImageName;
                // $img = Image::make($sPath);
                // $img->resize(450,600);
                // $img->save($dPath);

                $blog->image = $newImageName;
                $blog->save();

            }
            $request->session()->flash('success','Blog details updated successfully....');

            return response()->json([
                'status' => true,
                'message' => 'Blog details updated successfully....'
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
   
    }

    // delete Operation 

    public function destroy($blogId, Request $request){

        $blog = Blog::find($blogId);

        // $category = Category::find($categoryId);
        if(empty($blogId)){
            // return redirect()->route('categories.index');
            $request->session()->flash('error', 'Blog Not Found');
            return response()->json([
                'status' => true,
                'message' => 'Blog not found',
            ]);
        }

         // delete categories file
         File::delete(public_path().'upload/blogs/thumb/' .$blog->image);
         File::delete(public_path().'upload/blogs/' .$blog->image);

         $blog->delete();

         $request->session()->flash('success', 'Blog Deleted Successfully');
         return response()->json([
            'status' => true,
            'message' => 'Blog deleted successfully'
        ]);
    }


}
