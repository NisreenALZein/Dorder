<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use App\Models\User ;
use App\Models\Area ;
use App\Models\Monitor ;
use App\Models\Delivery ;
use App\Models\City ;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Str ;


class DeliveryController extends Controller
{
    
    public function index()
    {
        $deliveries = Delivery::all() ;
          $areas = Area::all() ;
          $cities = City::all() ;
        return view('delivery.show',['deliveries'=>$deliveries,'areas'=>$areas,'cities'=>$cities]) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $monitors = User::where('type','monitor')->get() ;
        $deliveries = User::where('type','deliver')->get() ;
        $areas = Area::all() ;
        return view('delivery.add',['monitors'=>$monitors,'deliveries'=>$deliveries,'areas'=>$areas]) ;
       
       
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
        
        $customer = User::where('name',$request->customer)->first() ;
        $customer_id = $customer->id ;
        $monitor = User::where('name',$request->monitor)->first() ;
        $monitor_id= $monitor->id ;
        $area = Area::where('title',$request->area)->first() ;
        $area_id = $area->id ;

                  
    
   
   $delivery = Delivery::where([['user_id',$customer_id],['monitor_id',$monitor_id],['area_id',$area_id]])->first() ;

       if($delivery)
       {
        return redirect()->back()->withErrors('المراسل موجودة مسبقا') ;
       }else{ 

        Delivery::create([
            'uuid'=>Str::uuid(),
            'user_id'=>$customer_id,
            'area_id'=>$area_id,
            'monitor_id'=>$monitor_id
            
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
    public function edit(string $uuid)
    {
        $del = Delivery::where('uuid',$uuid)->first() ;
        $areas = Area::all() ;
        $deliveries = User::where('type','deliver')->get();
        $monitors = User::where('type','monitor')->get();
        return view('delivery.edit',['del'=>$del,'areas'=>$areas,'deliveries'=>$deliveries,'monitors'=>$monitors]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        
        $delivery = User::where('name',$request->delivery)->first() ;
        $delivery_id = $delivery->id ;
        $monitor = User::where('name',$request->monitor)->first() ;
        $monitor_id= $monitor->id ;
        $area = Area::where('title',$request->area)->first() ;
        $area_id = $area->id ;
 
        $del = Delivery::where([['user_id',$delivery_id],['monitor_id',$monitor_id],['area_id',$area_id]])->first() ;


       if($del)
       {
       return redirect()->back()->withErrors('المشرف موجودة مسبقا') ;
       }
        else{
        $data = [
            'user_id'=>$delivery_id,
            'area_id'=>$area_id,
            'monitor_id'=>$monitor_id
        ] ;
        $delivery = Delivery::where('uuid',$request->uuid)->first() ;
        $delivery->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    }
    
    public function delete(string $uuid)
    {
        $del = Delivery::where('uuid',$uuid)->first() ;
        $areas = Area::all() ;
        
        $monitors = User::where('type','monitor')->get();
        $del->delete() ;
        $deliveries= Delivery::all() ;
       return view('delivery.show',['areas'=>$areas,'deliveries'=>$deliveries,'monitors'=>$monitors]);


       // return view('delivery.delete',['areas'=>$areas,'deliveries'=>$deliveries,'customers'=>$customers,'monitors'=>$monitors]);
  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $deliveries= Delivery::withTrashed()->where('uuid',$uuid)->restore() ;
      $deliveries= Delivery::all() ;
      return view('delivery.show',['deliveries'=>$deliveries]) ;
       
    }
    public function trashed()
    {
        $trachedModels = Delivery::onlyTrashed()->get() ; 
        $areas = Area::all() ;
        $customers = User::where('type','customer')->get();
        $monitors = User::where('type','monitor')->get();
       return view('delivery.index',['deliveries'=>$trachedModels,'areas'=>$areas,'customers'=>$customers,'monitors'=>$monitors])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= Delivery::withTrashed()->where('uuid',$uuid)->first() ;
        $model->forceDelete() ;
        $deliveries = Delivery::all() ;
        return view('delivery.show',['deliveries'=>$deliveries]) ;
    }
}
