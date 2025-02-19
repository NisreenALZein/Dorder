<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use App\Models\User ;
use App\Models\Area ;
use App\Models\City ;
use App\Models\Monitor ;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Str ;


class MonitorController extends Controller
{

    /*public function search(Request $request){
        $query = $request->input('area') ;
        $results =[] ;
        if($query){
            $results = Area::where('title','LIKE',"%{$query}%")->get() ;
        }
        return view('search',compact('results','query')) ;
    }*/
       
    public function index()
    {
        $monitors = Monitor::all() ;
        $areas = Area::all() ;
        $cities = City::all() ;
        return view('monitor.show',['monitors'=>$monitors,'areas'=>$areas,'cities'=>$cities]) ;
    }

    /**
     * Show the form for creating a new resource.
     */ 
    public function search()
    {
        return view('monitor.sear') ;
    }

    public function sear(request $request)
    {
        $area = Area::where('title',$request->area)->first() ;
        $area_id = $area->id ;
        $monitors = Monitor::where('area_id', $area_id)->get() ;
       
        return view('monitor.search',['monitors'=>$monitors,'area'=>$area]) ; 
    } 

    public function create()
    {
        $monitors = User::where('type','monitor')->get() ;
        $areas = Area::all() ;
        $cities = City::all() ;
        return view('monitor.add',['monitors'=>$monitors,'areas'=>$areas,'cities'=>$cities]) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
        
        $customer = User::where('name',$request->customer)->first() ;
        $customer_id = $customer->id ;

        $area = Area::where('title',$request->area)->first() ;
        $area_id= $area->id ;
        
         
        $monitor = Monitor::where([['user_id', $customer->id],['area_id',$area_id]])->first();

                   
                    if($monitor )
                    {
                     return redirect()->back()->withErrors('المشرف موجود مسبقا') ;
                    }
                    else{ 
             
                     Monitor::create([
                         'uuid'=>Str::uuid(),
                         'user_id'=>$customer_id,
                         'area_id'=>$area_id,
                         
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
        $monitor = Monitor::where('uuid',$uuid)->first() ;
        $areas = Area::all() ;
        $cities = City::all() ;
         $monitors =  User::all() ;
        return view('monitor.edit',['monitors'=>$monitors,'areas'=>$areas,'monitor'=>$monitor,'cities'=>$cities]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {


        $mon = User::where('name',$request->monitor)->first() ;

        $area = Area::where('title',$request->area)->first() ;
        
        $monitor = Monitor::where([['user_id',$mon->id],['area_id',$area->id]])->first() ;

                    
                    if($monitor)
                    {
                     return redirect()->back()->withErrors('المشرف موجود مسبقا') ;
                    }
        else{
        $data = [
            'user_id'=>$mon->id,
            'area_id'=>$area->id
        ] ;
        $monitor = Monitor::where('uuid',$request->uuid)->first() ;
        $monitor->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    
    }
    
    public function delete(string $uuid)
    {
        $monitors = Monitor::where('uuid',$uuid)->first() ;
        $customers = User::where('type','customer')->get() ;
        $cities = City::all() ;
       $areas = Area::all();
        $monitors->delete() ;
        $monitors = Monitor::all() ; 
        return view('monitor.show',['monitors'=>$monitors,'customers'=>$customers,'areas'=>$areas,'cities'=>$cities]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $monitors = Monitor::withTrashed()->where('uuid',$uuid)->restore() ;
      $monitors= Monitor::all() ;
      $areas = Area::all() ;
      $cities = City::all() ;
      return view('monitor.show',['monitors'=>$monitors,'areas'=>$areas,'cities'=>$cities]) ;
       
    }
    public function trashed()
    {
        $trachedModels = Monitor::onlyTrashed()->get() ; 
        $customers = User::where('type','customer') ;
        $areas = Area::all();
       return view('monitor.index',['monitors'=>$trachedModels,'customers'=>$customers,'areas'=>$areas])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= Monitor::withTrashed()->where('uuid',$uuid)->first() ;
        $model->forceDelete() ;
        $monitors = Monitor::all() ;
        $areas = Area::all() ;
        return view('monitor.show',['monitors'=>$monitors,'areas'=>$areas]) ;
    }
}
