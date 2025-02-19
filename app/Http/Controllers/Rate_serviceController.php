<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;  
use Illuminate\Support\Str ;
use App\Models\Rate_service ;
use App\Models\User ;


class Rate_serviceController extends Controller
{
    
    public function index()
    {
        $rates = Rate_service::all() ;
        return view('rate_services.show',['rates'=>$rates]) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = User::where('type','customer')->get()  ;
        return view('rate_services.add',['customers'=>$customers]) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
         
            'rate'=>'required|integer|min:1|max:10|regex:/[0-9]/'	,
            'review'=>'required|string',
            'services_id'=>'required|integer|regex:/[0-9]/'
            
        ]);
        
        if ($validator->fails()) {
            return $validator->errors()->first();
        }


        $customer = User::where('name',$request->customer)->first() ;
        $id= $customer->id ;

    
       $rates = Rate_service::where([['rate',$request->rate] ,['user_id',$id],['services_id',$request->services_id]])->first() ;
      $custom = Rate_service::where('user_id',$id)->first() ;
       
            if($rates)
            {
             return redirect()->back()->withErrors('التقييم موجودة مسبقا') ;
            }elseif($custom)
            {
                return redirect()->back()->withErrors(' لايمكن التقييم اكثرمن مرة ') ; 
            }
            else{ 
     
             Rate_service::create([
                 'uuid'=>Str::uuid(),
                 'rate'=>$request->rate,
                 'review'=>$request->review,
                 'services_id'=>$request->services_id,
                 'user_id'=>$id,
                 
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
        $rates = Rate_service::where('uuid',$uuid)->first() ;
        $customers = User::where('type','customer')->get()  ;
        return view('rate_services.edit',['rates'=>$rates,'customers'=>$customers]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $validator = Validator::make($request->all(), [
         
            'rate'=>'required|integer|min:1|max:10|regex:/[0-9]/'	,
            'review'=>'required|string',
            'services_id'=>'required|integer|regex:/[0-9]/'
            
        ]);

        if ($validator->fails()) {
            return $this->requiredField($validator->errors()->first());
        }

        $customer = User::where('name',$request->customer)->first() ;
        $id= $customer->id ;
        $rates = Rate_service::where([['rate',$request->rate] ,['user_id',$id],['services_id',$request->services_id]])->first() ;
        $custom = Rate_service::where('user_id',$id)->first() ;
     
      
        if($rates)
        {
         return redirect()->back()->withErrors('التقييم موجودة مسبقا') ;
        }elseif($custom)
        {
            return redirect()->back()->withErrors(' لايمكن التقييم اكثرمن مرة ') ; 

        }
        else{

        $data = [
            'rate'=>$request->rate,
            'review'=>$request->review,
            'services_id'=>$request->services_id,
            'user_id'=>$id,
        ] ;
        $rates = Rate_service::where('uuid',$request->uuid)->first() ;
        $rates->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    }
    
    public function delete(string $uuid)
    {
        $rates = Rate_service::where('uuid',$uuid)->first() ;
        $customers = User::where('type','customer')  ;
        $rates->delete() ;
        $rates = Rate_service::all() ;
        return view('rate_services.show',['rates'=>$rates,'customers'=>$customers]);
       // return view('rate_services.delete',['rates'=>$rates,'customers'=>$customers]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $rates= Rate_service::withTrashed()->where('uuid',$uuid)->restore() ;
      $rates= Rate_service::all() ;
      return view('rate_services.show',['rates'=>$rates]) ;
       
    }
    public function trashed()
    {
        $trachedModels = Rate_service::onlyTrashed()->get() ; 
        $customers= User::where('type','customer') ;
       return view('rate_services.index',['rates'=>$trachedModels,'customers'=>$customers])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= Rate_service::withTrashed()->where('uuid',$uuid)->first() ;
        $model->forceDelete() ;
        $rates= Rate_service::all() ;
        return view('rate_services.show',['rates'=>$rates]) ;
    }
    

}
