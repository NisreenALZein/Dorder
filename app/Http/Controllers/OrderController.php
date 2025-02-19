<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;  
use Illuminate\Support\Str ;
use App\Models\Order ;
use App\Models\User ;
use App\Models\Address_book ;
use App\Http\Trait\UploadImage ;


class OrderController extends Controller
{
    use UploadImage ;

    public function index()
    {
        $orders = Order::all() ;
        $deliveries = User::where('type','deliver') ;
        $customers = User::where('type','customer') ;
        $addresses = Address_book::all() ;
        return view('order.show',['orders'=>$orders,'deliveries'=>$deliveries,'customers'=>$customers,'addresses'=>$addresses]) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $deliveries = User::where('type','deliver')->get() ;
        $customers = User::where('type','customer')->get() ;
        $addresses = Address_book::all() ;
        
        return view('order.add',['deliveries'=>$deliveries,'users'=>$customers,'addresses'=>$addresses]) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
         'order'=>'required|string',
         'file'=>'required|file|mimes:png,jpeg,jpg',
        
        ]);

       if ($validator->fails()) {
            return $validator->errors()->first();
        }

        $order = Order::where([['order',$request->order],['images',$request->images]])->first() ;
      $delivery = User::where([['type','deliver'],['name',$request->delivery]])->first() ;
      $address = Address_book::where('address',$request->address)->first() ; 
      $address_id = $address->id ;
      $image = $this->uploadimage($request,'image');
      $user = User::where([['type','customer'],['name',$request->customer]])->first() ;
      $user_id = $user->id ;
     
       if($order)
       {
        return redirect()->back()->withErrors('الطلب موجود مسبقا') ;
       }else{ 
        $img = $this->uploadimage($request,'image') ;

        Order::create([
            'uuid'=>Str::uuid(),
            'order'=>$request->order,
            'images'=>$img,
            'delivery_id'=>$delivery->id,
            'scheduledTime'=>$request->scheduledTime?$request->scheduledTime:null ,
            'estimatedTime'=>$request->estimatedTime?$request->estimatedTime:null,
            'address_id'=>  $address_id,
            'startDeliveryTime'=>$request->startDeliveryTime?$request->startDeliveryTime:null ,
            'receivedTime'=>$request->receivedTime?$request->receivedTime:null ,
            'Canceled'=>$request->Canceled?$request->Canceled:0 ,
            'IsVoice'=>$request->IsVoice?$request->IsVoice:0 ,
            'VoiceUrl'=>$request->VoiceUrl?$request->VoiceUrl:null ,
            'images'=>$image ,
            'CancelNote'=>$request->CancelNote?$request->CancelNote:null ,
              'user_id'=> $user_id,
        
            ]);

            return redirect()->back()->withInput() ;
       }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $packages = Package::find($id) ;
        return view('package.edit',['packages'=>$packages]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'title' =>'required|string',
            'image'=>'required|string',
            'count_of_order'=>'required|integer|regex:/[0-9]/',
            'package_price'=>'required|integer|regex:/[0-9]/',
            'order_price'=>'required|integer|regex:/[0-9]/',
            
        ]);

        if ($validator->fails()) {
            return $validator->errors()->first();
        }

        $package = Package::where('title',$request->title) ;
              
       if($package)
       {
        return redirect()->back()->withErrors('الاشتراك موجودة مسبقا') ;
       }
        else{
        $data = [
            'title'=>$request->title,
            'image'=>$request->image,
            'count_of_order'=>$request->count_of_order,
            'package_price'=>$request->package_price,
            'order_price'=>$request->order_price,
          
        ] ;
        $package = Package::where('id',$request->id)->first() ;
        $package->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    }
    
    public function delete(string $id)
    {
        $packages = Package::find($id) ;
      
        $packages->delete() ;
        return view('package.delete',['packages'=>$packages]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $id)
    {
       $packages= Package::withTrashed()->where('id',$id)->restore() ;
    $packages = Package::all() ;
      return view('package.show',['packages'=>$packages]) ;
       
    }
    public function trashed()
    {
        $trachedModels = Package::onlyTrashed()->get() ; 
       
       return view('package.index',['packages'=>$trachedModels])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $id)
    {
        $model= Package::withTrashed()->find($id) ;
        $model->forceDelete() ;
        $packages= Package::all() ;
        return view('package.show',['packages'=>$packages]) ;
    } 

   



}
