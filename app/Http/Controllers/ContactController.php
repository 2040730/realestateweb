<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class ContactController extends Controller
{


    
    public function index(Request $request){ 

        $contacts = Contact::latest('id');
        if(!empty($request->get('keyword'))){
            $contacts = $contacts->where('contacts.name', 'like', '%'.$request->get('keyword').'%');
            $contacts = $contacts->orwhere('contacts.email', 'like', '%'.$request->get('keyword').'%');
        }
        $contacts = $contacts->paginate(10);

       return view('admin.contact.list', compact('contacts'));
  
    }   

   public function detail($id){

    $contacts = Contact::find($id);
    return view('admin.contact.detail', compact('contacts'));
    }


// contact us data sto
    public function contact_store(Request $request){

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'message' => 'required',
            'email' => 'required',
            'phone' => 'required'
        ]);

        if($validator->passes()){

            $contact = new Contact();
            $contact->name = $request->name;
            $contact->email = $request->email;
            $contact->phone = $request->phone;
            $contact->subject = $request->subject;
            $contact->message = $request->message;

            $contact->save();

            
            $request->session()->flash('success','Your request has been successfully');

            return response()->json([
                'status' => true,
                'message' => 'Your request has been successfully'
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
        
    }


}
