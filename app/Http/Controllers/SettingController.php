<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;  
use Illuminate\Support\Str ;
use App\Models\Setting ;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = Setting::all() ;
        return view('setting.show',['settings'=>$settings]) ;
    }

    public function create()
    {
        return view('setting.add') ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
           
            'WaitingTime' =>'required|integer|min:5|max:60|regex:/[0-9]/',
          
        ]);

       if ($validator->fails()) {
            return $validator->errors()->first();
        }

      $setting = Setting::where('WaitingTime',$request->WaitingTime)->first();

       if($setting)
       {
        return redirect()->back()->withErrors('الزمن موجود مسبقا') ;
       }else{ 

        Setting::create([
            'uuid'=>Str::uuid(),
            'WaitingTime'=>$request->WaitingTime,
            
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
        $settings = Setting::where('uuid',$uuid)->first() ;
        return view('setting.edit',['settings'=>$settings]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $validator = Validator::make($request->all(), [
            'WaitingTime' =>'required|integer|min:5|max:60|regex:/[0-9]/',
            
        ]);

        if ($validator->fails()) {
            return $validator->errors()->first();
        }

        $setting = Setting::where('WaitingTime',$request->WaitingTime)->first() ;
              
       if($setting)
       {
        return redirect()->back()->withErrors('الزمن موجود مسبقا') ;
       }
        else{
        $data = [
            'WaitingTime'=>$request->WaitingTime,
          
        ] ;
        $setting = Setting::where('uuid',$request->uuid)->first() ;
        $setting->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    }
    
    public function delete(string $uuid)
    {
        $settings = Setting::where('uuid',$uuid)->first() ;
      
        $settings->delete() ;
        return view('setting.delete',['settings'=>$settings]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $settings= Setting::withTrashed()->where('uuid',$uuid)->restore() ;
       $settings = Setting::all() ;
      return view('setting.show',['settings'=>$settings]) ;
       
    }
    public function trashed()
    {
        $trachedModels = Setting::onlyTrashed()->get() ; 
       
       return view('setting.index',['settings'=>$trachedModels])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= Setting::withTrashed()->where('uuid',$uuid)->first() ;
        $model->forceDelete() ;
        $settings= Setting::all() ;
        return view('setting.show',['settings'=>$settings]) ;
    }
  
}
