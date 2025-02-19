<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use App\Models\Package ;
use Illuminate\Support\Facades\Validator;  
use Illuminate\Support\Str ;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all() ;
        return view('package.show',['packages'=>$packages]) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('package.add') ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
         
            'title' =>'required|string',
            'image'=>'required|file|mimes:png,jpeg,jpg',
            'count_of_order'=>'required|integer|regex:/[0-9]/',
            'package_price'=>'required|integer|regex:/[0-9]/',
            'order_price'=>'required|integer|regex:/[0-9]/',
        ]);

       if ($validator->fails()) {
            return $validator->errors()->first();
        }

        $package = Package::where([['title',$request->title] ,['count_of_order',$request->count_of_order],['package_price',$request->package_price]])->first() ;
        
       if($package)
       {
        return redirect()->back()->withErrors('الاشتراك موجودة مسبقا') ;
       }else{ 

        Package::create([
            'uuid'=>Str::uuid(),
            'title'=>$request->title,
            'image'=>$request->image,
            'count_of_order'=>$request->count_of_order,
            'package_price'=>$request->package_price,
            'order_price'=>$request->order_price,
        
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
        $packages = Package::where('uuid',$uuid)->first() ;
        return view('package.edit',['packages'=>$packages]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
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

        $package = Package::where([['title',$request->title] ,['count_of_order',$request->count_of_order],['package_price',$request->package_price]])->first() ;
        
              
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
        $package = Package::where('uuid',$request->uuid)->first() ;
        $package->update($data) ;
        return redirect()->back()->withInput()->withErrors('تم التعديل');
        }
    }
    
    public function delete(string $uuid)
    {
        $packages = Package::where('uuid',$uuid)->first() ;
      
        $packages->delete() ;
        $packages = Package::all() ;
        return view('package.show',['packages'=>$packages]) ;

       // return view('package.delete',['packages'=>$packages]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $packages= Package::withTrashed()->where('uuid',$uuid)->restore() ;
    $packages = Package::all() ;
      return view('package.show',['packages'=>$packages]) ;
       
    }
    public function trashed()
    {
        $trachedModels = Package::onlyTrashed()->get() ; 
       
       return view('package.index',['packages'=>$trachedModels])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= Package::withTrashed()->where('uuid',$uuid)->first() ;
        $model->forceDelete() ;
        $packages= Package::all() ;
        return view('package.show',['packages'=>$packages]) ;
    }
}
