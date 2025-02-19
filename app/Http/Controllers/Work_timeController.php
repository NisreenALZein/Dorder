<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use App\Models\Work_time;
use App\Http\Trait\GeneralTrait ;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str ; 

class Work_timeController extends Controller
{
      /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $works= Work_time::all() ;
        return view('work_time.show',['works'=>$works]) ;
    }

    public function create()
    {
        return view('work_time.add') ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
             
            'dateName' =>'required',
            'FromTime'=>'required',
            'ToTime'=>'required',
          
        ]);

       if ($validator->fails()) {
            return $validator->errors()->first();
        }
  
        $work = Work_time::where([['dateName',$request->dateName] ,['FromTime',$request->FromTime],['ToTime',$request->ToTime]])->first() ;
       $date = Work_time::where('dateName',$request->dateName)->first() ;
            if($work)

            {
               return redirect()->back()->withErrors(['التوقيت موجود مسبقا']);

            }elseif($date)
            {
                return redirect()->back()->withErrors([' التوقيت موجود في هذا التاريخ ']);

            }
            elseif ($request->FromTime > $request->ToTime) {

               return redirect()->back()->withErrors(['لايمكن الاضافة']);

            }elseif ($request->FromTime == $request->ToTime) {

               return redirect()->back()->withErrors(['لايمكن الاضافة']);
            }
             else{

                  Work_time::create([
                    'uuid'=>Str::uuid() ,
                    'dateName'=>$request->dateName,
                    'FromTime'=>$request->FromTime,
                    'ToTime'=>$request->ToTime,
                    ]);
               
                    return redirect()->back()->withInput() ;
 
 }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $uuid)
    {
        $works = Work_time::where('uuid',$uuid)->first() ;
        return view('work_time.edit',['works'=>$works]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
    
        $validator = Validator::make($request->all(), [
         
            'FromTime'=>'required',
            'ToTime'=>'required',
        ]);

        if ($validator->fails()) {
            return $validator->errors()->first();
        }

        $work = Work_time::where([ ['FromTime',$request->FromTime],['ToTime',$request->ToTime]])->first() ;

            if($work)
            {
                return redirect()->back()->withErrors(['التوقيت موجود مسبقا']);
        }
        else{
            $dateName =  Work_time::where('uuid',$request->uuid)->first() ;
        $data = [
            'dateName'=>$dateName->dateName ,
            'FromTime'=>$request->FromTime,
            'ToTime'=>$request->ToTime,
        ] ;
        $work = Work_time::where('uuid',$request->uuid)->first() ;
        $work->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    
    }
    
    public function delete(string $uuid)
    {
        $works = Work_time::where('uuid',$uuid)->first() ;
        $works->delete() ;
     
        return view('work_time.delete',['works'=>$works]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $works= Work_time::withTrashed()->where('uuid',$uuid)->restore() ;
       $works = Work_time::all() ;
      return view('work_time.show',['works'=>$works]) ;
       
    }
    public function trashed()
    {
        $trachedModels = Work_time::onlyTrashed()->get() ; 
       return view('work_time.index',['works'=>$trachedModels])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= Work_time::withTrashed()->where('uuid',$uuid) ;
        $model->forceDelete() ;
        $works= Work_time::all() ;
        return view('work_time.show',['works'=>$works]) ;
    }

  
}
