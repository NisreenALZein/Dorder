<?php

namespace App\Http\Controllers ;

use Illuminate\Http\Request;
use App\Models\User ;
use Illuminate\Support\Facades\Validator;  
use Illuminate\Support\Str ;
use App\Models\Area ;
use App\Models\Package ;
use App\Http\Trait\GeneralTrait ;
use App\Http\Trait\UploadImage ;
use App\Models\Setting ;



class UserController extends Controller
{
    use GeneralTrait ;
    use UploadImage ;

    public function control()
    {
        return view('dashboard.controle') ;
    }

    public function search(request $request)
    {
        try{
            $usersQuery = User::query() ;
            if(true)
            {
                $usersQuery->where('type','customer') ;
              
            }
            if(!is_null($request->name)) 
            {
                $usersQuery->where('name', $request->name) ;
                
            }
            if(!is_null($request->mobile ))
            {
              $usersQuery->where('mobile', $request->mobile) ;
              
            }
            if(!is_null($request->address))
            {
                $usersQuery->where('address', $request->address) ; 
            }
         
            $users =   $usersQuery->get() ;
            
            return view('customer.show',['users'=>$users]) ;

        }
        catch (\Exception $ex) {
            return $this->apiResponse(null,false,$ex->getMessage(),500);
         }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('type','customer')->orWhere('type','monitor')->orWhere('type','deliver')->get() ;
        return view("customer.show",["users"=>$users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $area = Area::all() ;
        $package = Package::all() ;
        return view('customer.add',['area'=>$area,'package'=>$package]) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
        $validator = Validator::make($request->all(), [
        'name'=>'required|string',
        'mobile'=>'required|integer|regex:/[0-9]/',
        'email'=>'required|email|unique:users,email',
        'password'=>'required|string',
        'address'=>'required|string|regex:/[a-zA-Z]/',
        'profile_image'=>'file|mimes:jpg,png,jpeg,jfif',
        'subscription_fees'=>'required|integer|min:1|max:400',
        'notes'=>'required|string|regex:/[a-z]/',
        'type'=>'required|string|in:customer,deliver,monitor',
        'active'=>'required|boolean',
        'Expire'=>'required|date'
         
    ]);

    if ($validator->fails()) {
        return $validator->errors()->first();
    }
  
    $area = Area::where('title',$request->area)->first() ;
    $area_id = $area->id ;
    $package = Package::where('title',$request->package)->first() ;
    $package_id = $package->id ;
    
    
       $user = User::where('email',$request->email)->first() ;
        if($user)
        {
            return to_route('customer.show')->with('error','the user already exists'); 

        }elseif($request->active == 0)
        {
            return to_route('customer.show')->with('error','you cant added because your supscribe is not active '); 


        }else{

            $img = $this->uploadimage($request,'image') ;
          
            User::create([
                'uuid'=>Str::uuid(),
                 'name'=>$request->name,
                 'email'=>$request->email,
                 'mobile'=>$request->mobile,
                 'password'=>$request->password,
                 'address'=>$request->address,
                 'profile_image'=>$img,
                 'subscription_fees'=>$request->subscription_fees,
                 'notes'=>$request->notes,
                 'type'=>$request->type,
                 'active'=>$request->active,
                 'Expire'=>$request->Expire,
                 'area_id'=>$area_id,
                 'package_id'=>$package_id
                ]);
    
            return to_route('customer.show')->with('added','you added data successfully');
            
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
        $user = User::where('uuid',$uuid)->first() ;
        $areas = Area::all() ;
        $packages = Package::all() ;
        return view('customer.edit',['user'=>$user,'areas'=>$areas,'packages'=>$packages]) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        
        $validator = Validator::make($request->all(), [
            'name'=>'required|string',
            'mobile'=>'required|string',
            'email'=>'required|email|unique:users,email',
            'address'=>'required|string',
            'profile_image'=>'file|mimes:jpg,png,jpeg,jfif',
            'subscription_fees'=>'required|integer|min:1|max:400',
            'notes'=>'required|string|regex:/[a-z]/',
            'type'=>'required|string|in:customer,deliver,monitor',
            'active'=>'required|boolean',
        
            
             
        ]);
    
        if ($validator->fails()) {
            return $validator->errors()->first();
        }else{

            $img = $this->uploadimage($request,'image') ;
            $area = Area::where('title',$request->area)->first() ;
            $area_id = $area->id ;
           $package = Package::where('title',$request->package)->first() ;
         $package_id = $package->id ;

         $user = User::where('uuid',$request->uuid)->first() ;
         if($user){
            $data = [
                'name'=>$request->name,
                'email'=>$request->email,
                'mobile'=>$request->mobile,
                'address'=>$request->address,
                'profile_image'=>$img,
                'subscription_fees'=>$request->subscription_fees,
                'notes'=>$request->notes,
                'type'=>$request->type,
                'active'=>$request->active,
             
                'area_id'=>$area_id,
                'package_id'=>$package_id
            ] ;
            $user->update($data) ;
            return redirect()->back()->withInput()->withErrors('تم التعديل');
         }

        }

  

    }

    public function delete(string $uuid)
    {
        $users = User::where('uuid',$uuid)->first() ;
      
        $users->delete() ;
        $users = User::all() ;
        return view('customer.show',['users'=>$users]) ;
       // return view('customer.delete',['users'=>$users]) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function restore(string $uuid)
    {
       $users= User::withTrashed()->where('uuid',$uuid)->restore() ;
       $users = User::all() ;
      return view('customer.show',['users'=>$users]) ;
       
    }
    public function trashed()
    {
        $trachedModels = User::onlyTrashed()->get() ; 
       
       return view('customer.index',['users'=>$trachedModels])->withErrors('البيانات المحذوفة') ;
        
    }
    public function destroy(string $uuid)
    {
        $model= User::withTrashed()->where('uuid',$uuid)->first() ;
        $model->forceDelete() ;
        $users= User::all() ;
        return view('setting.show',['users'=>$users]) ;
    }
}
