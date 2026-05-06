<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Newsletter;
use Illuminate\Support\Facades\Validator;


class NewsletterController extends Controller
{

    public function index(Request $request){ 

        $newsletters = Newsletter::latest('id');
        if(!empty($request->get('keyword'))){
            $newsletters = $newsletters->where('newsletters.name', 'like', '%'.$request->get('keyword').'%');
            $newsletters = $newsletters->orwhere('newsletters.email', 'like', '%'.$request->get('keyword').'%');
        }
        $newsletters = $newsletters->paginate(10);

       return view('admin.newsletter.list', compact('newsletters'));
  
    }   
    
    public function email_store(Request $request){ 

        $validator = Validator::make($request->all(),[
            'email'=> 'required | unique:newsletters',
        ]);


         if($validator->passes()){
 
            $newsletter = new Newsletter();
            $newsletter->email = $request->email;
            $newsletter->save();

            session()->flash('success', 'Newsletter Subscribed Successfully..');
            return response()->json([
                'status' => true,
                'message' => 'Newsletter Subscribed Successfully..'
            ]);


        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
    }
}
