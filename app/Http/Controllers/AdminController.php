<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth ;
use App\Models\User ;
use Illuminate\Support\Facades\Validator;  


class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit()
    {
        $user = Auth::user() ;
    if($user->type == 'admin')
    {
        $admin = User::where('uuid',$user->uuid)->first() ;
  
        return view('admin.update-profile',['admin'=>$admin]) ;
  
    }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $validator = Validator::make($request->all(), [
         'name'=>'required|string' ,
        'mobile'=>'required|regex:/(0)[0-9]/|max:10|min:4',
       
        'address'=>'required|string',
        'profile_image'=>'required|file|mimes:jpg,png,jpeg,jfif',
        'notes'=>'required|string',
        'active'=>'required|boolean',
       
    ]); 
    if ($validator->fails()) {
        return  $validator->errors()->first();
    }
  

      $data = [
        'name'=>$request->name,
        'email'=>$request->email,
        'mobile'=>$request->mobile,
        'address'=>$request->address,
        'profile_image'=>$request->profile_image,
        'notes'=>$request->notes,
        'active'=>$request->active
         ] ;
        $admin = User::where('uuid',$request->uuid)->first() ;
           $admin->update($data) ;
          return redirect()->back()->withInput()->withErrors('تم التعديل');

      
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
