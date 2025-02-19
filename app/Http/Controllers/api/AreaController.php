<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Area ;
use App\Models\City ;
use App\Http\Trait\GeneralTrait ;

class AreaController extends Controller
{
   use GeneralTrait ;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $areas = Area::all() ;
       
        echo "{"."<br>".'data'." "."[" ;
        foreach($areas as $area)
        {
            $city = City::where('id',$area->city_id)->get()  ;
            foreach($city as $c)
            {
                echo   $c->title." =>"."<br>"  .$area." ,"."<br>" ;
             
            }
           
        }echo "]" ;
          
    
 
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
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
