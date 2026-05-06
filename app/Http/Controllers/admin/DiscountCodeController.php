<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\DiscountCoupon; 
use Illuminate\Support\Carbon;


class DiscountCodeController extends Controller
{
    public function index(Request $request){

        $discountCoupons = DiscountCoupon::latest();

        if(!empty($request->get('keyword'))){
            $discountCoupons = $discountCoupons->where('name', 'like', '%'.$request->get('keyword').'%');
            $discountCoupons = $discountCoupons->orwhere('code', 'like', '%'.$request->get('keyword').'%');

        }
        $discountCoupons = $discountCoupons->paginate(10);
        return view('admin.coupon.list', compact('discountCoupons'));
    }

    // public function create
    public function create(){
        return view('admin.coupon.create');
    }

    // public function store
    public function store(Request $request){

        $validator = Validator::make($request->all(),[
            'code' => 'required',
            'type' => 'required ',
            'discount_amount'=> 'required',
            'status'=> 'required',

        ]);
        if($validator->passes()){


            // starting date must greater than the current date

            if(!empty($request->starts_at)){

                $now = Carbon::now();

                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);

                if($startAt->lte($now) == true){

                    return response()->json([
                        'status' => false,
                        'errors' => ['starts_at' => 'Start date can not be less than current time'],
                    ]);
                }
            }

            // expiry date must be greater than start date

            
            if(!empty($request->starts_at)  && !empty($request->expires_at)){

                $expiresAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->expires_at);
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);

                if($expiresAt->lte($startAt) == true){

                    return response()->json([
                        'status' => false,
                        'errors' => ['expires_at' => 'Expiry date must be greater than start date'],
                    ]);
                }
            }

            $discountCode = new DiscountCoupon();
            $discountCode->code =  $request->code;
            $discountCode->name =  $request->name;
            $discountCode->description =  $request->description;
            $discountCode->max_uses =  $request->max_uses;
            $discountCode->max_uses_user =  $request->max_uses_user;
            $discountCode->type =  $request->type;
            $discountCode->discount_amount =  $request->discount_amount;
            $discountCode->min_amount =  $request->min_amount;
            $discountCode->status =  $request->status;
            $discountCode->starts_at =  $request->starts_at;
            $discountCode->expires_at =  $request->expires_at;
            $discountCode->save();

            $message = 'Discount Coupon Added Successfully...';
            session()->flash('success', $message);
            return response()->json([
                'status' => true,
                'message' => $message,
             ]);


        }else{
            return response()->json([
               'status' => false,
               'errors' => $validator->errors()
            ]);
        }
    }

    // public function edit
    public function edit(Request $request, $id){

        $coupon = DiscountCoupon::find($id);
        if($coupon == null){
            session()->flash('error', 'Record not found');
            return redirect()->route('coupons.index');
        }
        $data['coupon'] = $coupon;
        return view('admin.coupon.edit', $data);
    }

    //  update method
    public function update(Request $request, $id){
        
        $discountCode = DiscountCoupon::find($id);
        if($discountCode == null){
            session()->flash('error', 'Record not found');
            return response()->json([
                'status' => true,
            ]);
        }


        $validator = Validator::make($request->all(),[
            'code' => 'required',
            'type' => 'required ',
            'discount_amount'=> 'required',
            'status'=> 'required',

        ]);
        if($validator->passes()){


            // starting date must greater than the current date

            // if(!empty($request->starts_at)){
            //     $now = Carbon::now();
            //     $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);
            //     if($startAt->lte($now) == true){
            //         return response()->json([
            //             'status' => false,
            //             'errors' => ['starts_at' => 'Start date can not be less than current time'],
            //         ]);
            //     }
            // }

            // expiry date must be greater than start date

            
            if(!empty($request->starts_at)  && !empty($request->expires_at)){

                $expiresAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->expires_at);
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);

                if($expiresAt->lte($startAt) == true){

                    return response()->json([
                        'status' => false,
                        'errors' => ['expires_at' => 'Expiry date must be greater than start date'],
                    ]);
                }
            }

            $discountCode->code =  $request->code;
            $discountCode->name =  $request->name;
            $discountCode->description =  $request->description;
            $discountCode->max_uses =  $request->max_uses;
            $discountCode->max_uses_user =  $request->max_uses_user;
            $discountCode->type =  $request->type;
            $discountCode->discount_amount =  $request->discount_amount;
            $discountCode->min_amount =  $request->min_amount;
            $discountCode->status =  $request->status;
            $discountCode->starts_at =  $request->starts_at;
            $discountCode->expires_at =  $request->expires_at;
            $discountCode->save();

            $message = 'Discount Coupon Updated Successfully...';
            session()->flash('success', $message);
            return response()->json([
                'status' => true,
                'message' => $message,
             ]);


        }else{
            return response()->json([
               'status' => false,
               'errors' => $validator->errors()
            ]);
        }     

    }

    // destroy method
    public function destroy(Request $request, $id){

        $discountCode = DiscountCoupon::find($id);
        if($discountCode == null){
            session()->flash('error', 'Record not found');
            return response()->json([
                'status' => true,
            ]);
        }
         $discountCode->delete();

         $request->session()->flash('success', 'Coupon Deleted Successfully');
         return response()->json([
            'status' => true,
            'message' => 'Coupon deleted successfully'
        ]);
    }

}
