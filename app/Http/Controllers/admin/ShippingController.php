<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ShippingCharge;



class ShippingController extends Controller
{

    // create method

    public function create(){

        $countries = Country::get();
        $data['countries'] = $countries;

        $shippingCharges = ShippingCharge::select('shipping_charges.*','countries.name')
        ->leftjoin('countries', 'countries.id', 'shipping_charges.country_id')->get();


        $data['shippingCharges'] = $shippingCharges;

        return view('admin.shipping.create', $data);

    }

    // store method

    public function store(Request $request){

        $validator = Validator::make($request->all(),[
            'country'=> 'required',
            'amount' => 'required|numeric'
        ]);

        if($validator->passes()){

            $count = ShippingCharge::where('country_id', $request->country)->count();

            if($count > 0){
                session()->flash('error', 'Shipping already exists');

                return response()->json([
                    'status' => true,
                ]);
            }

            $shipping = new ShippingCharge();
            $shipping->country_id = $request->country;
            $shipping->amount = $request->amount;
            $shipping->save();

            session()->flash('success', 'Shipping added successfully');
            return response()->json([
                'status' => true,
            ]);


        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

    }

    // shipping edit method 


    public function edit($id){

        $shippingCharge = ShippingCharge::find($id);
        $countries = Country::get();
        $data['countries'] = $countries;
        $data['shippingCharge'] = $shippingCharge;


        return view('admin.shipping.edit', $data);
    }

    // shipping update method

    public function update($id, Request $request) {
        
        $shipping = ShippingCharge::find($id);
        

        $validator = Validator::make($request->all(),[
            'country'=> 'required',
            'amount' => 'required|numeric'
        ]);

        if($validator->passes()){
            

            if($shipping == null){

                session()->flash('error', 'Shipping Charge not found');
                return response()->json([
                    'status' => true,
                ]);
    
            }

            $shipping->country_id = $request->country;
            $shipping->amount = $request->amount;
            $shipping->save();

            session()->flash('success', 'Shipping Updated successfully');
            return response()->json([
                'status' => true,
            ]);


        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
        
    }


    // destroy method

    public function destroy($id, Request $request){

        $shippingCharge = ShippingCharge::find($id);

        if($shippingCharge == null){

            session()->flash('error', 'Shipping Charge not found');
            return response()->json([
                'status' => true,
            ]);

        }
        $shippingCharge->delete();

      session()->flash('success', 'Shipping Charge Deleted Successfully');
        return response()->json([
            'status' => true,
            'message' => 'Shipping Charge Deleted Successfully'
        ]);

    }

}
