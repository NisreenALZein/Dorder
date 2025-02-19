<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use App\Models\Area ;
use App\Models\City ;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Str ;

class AreaController extends Controller
{  

    public function index()
    {
        $areas = Area::all() ;
        $cities = City::all() ;
       return view("area.show",["areas"=>$areas,'cities'=>$cities]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cities = City::all() ;
        return view('area.add',['cities'=>$cities]) ;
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
            return $this->requiredField($validator->errors()->first());
        }
        $city = City::where('title',$request->city)->first() ;
        $id= $city->id ;
       $area = Area::where('title',$request->title)->first();
       $city =  Area::where('city_id',$id)->first();
      
       if($area && $city)
       {
        return redirect()->back()->withErrors('المنطقة موجودة مسبقا') ;
       }else{ 

        Area::create([
            'uuid'=>Str::uuid(),
            'title'=>$request->title,
            'city_id'=>$id,
            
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
        $areas = Area::where('uuid',$uuid)->first() ;
      
        $cities = City::all() ;
        return view('area.edit',['areas'=>$areas,'cities'=>$cities]);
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
            return $this->requiredField($validator->errors()->first());
        }

        $city = City::where('title',$request->city)->first() ;
        $id= $city->id ;
        $area = Area::where('title',$request->title)->first();
        $city =  Area::where('city_id',$id)->first();
              
       if($area && $city)
       {
        return redirect()->back()->withErrors('المنطقة موجودة مسبقا') ;
       }
        else{
        $data = [
            'title'=>$request->title,
            'city_id'=>$id
        ] ;
        $area = Area::where('uuid',$request->uuid)->first() ;
        $area->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    }
    
    public function delete(string $uuid)
    {
        $areas = Area::where('uuid',$uuid)->first() ;
        $cities = City::all() ;
        $areas->delete() ;
        $areas = Area::all() ;
        return view('area.show',['areas'=>$areas,'cities'=>$cities]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $areas= Area::withTrashed()->where('uuid',$uuid)->restore() ;
      $areas= Area::all() ;
      return view('area.show',['areas'=>$areas]) ;
       
    }
    public function trashed()
    {
        $trachedModels = Area::onlyTrashed()->get() ; 
        $cities= City::all() ;
       return view('area.index',['areas'=>$trachedModels])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= City::withTrashed()->where('uuid',$uuid) ;
        $model->forceDelete() ;
        $areas= Area::all() ;
        return view('area.show',['areas'=>$areas]) ;
    }
}
