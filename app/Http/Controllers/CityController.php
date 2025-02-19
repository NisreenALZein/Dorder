<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use App\Models\City ;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Str ;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cities = City::all() ;
        return view('city.show',['cities'=>$cities]) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('city.add') ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
         
            'title' =>'required|string',
            
        ]);

        if ($validator->fails()) {
            return  $validator->errors()->first();
        }
        $city = City::where('title',$request->title)->first() ;
        if($city)
        {
            return redirect()->back()->withErrors('المحافظة موجودة مسبقا') ;
        }else{

        City::create([
            'uuid'=>Str::uuid()->toString(),
            'title'=>$request->title,
            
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
        $cities = City::where('uuid',$uuid)->first() ;
        return view('city.edit',['cities'=>$cities]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
         
            'title' =>'required|string',
            
        ]);

        if ($validator->fails()) {
            return  $validator->errors()->first();
        }
           $city = City::where('title',$request->title)->first() ;
          
            if($city)
            {
              return redirect()->back()->withErrors(['المحافظة موجودة مسبقا']);
    
        }
        else{
        $data = [
            'title'=>$request->title,
        ] ;
        $city = City::where('uuid',$request->uuid)->first() ;
        $city->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    }
    
    public function delete(string $uuid)
    {
        $cities = City::where('uuid',$uuid)->first() ;
        $cities->delete() ;
        $cities = City::all() ;
        return view('city.show',['cities'=>$cities]) ;
        //return view('city.delete',['cities'=>$cities]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $cities= City::withTrashed()->where('uuid',$uuid)->restore() ;
      $cities= City::all() ;
      return view('city.show',['cities'=>$cities]) ;
       
    }
    public function trashed()
    {
        $trachedModels = City::onlyTrashed()->get() ; 
   
       return view('city.index',['cities'=>$trachedModels])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= City::withTrashed()->where('uuid',$uuid) ;
        $model->forceDelete() ;
        $cities= City::all() ;
        return view('city.show',['cities'=>$cities]) ;
    }
}
