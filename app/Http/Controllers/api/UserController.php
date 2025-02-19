<?php

namespace App\Http\Controllers\api ;
use App\Http\Trait\GeneralTrait ;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash ;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Package;
use App\Models\Area;
use App\Http\Controllers\Controller;
use App\Notifications\MailNotification ;
use App\Mail\WelcomeEmail ;
use Illuminate\Support\Facades\Mail ;


class UserController extends Controller
{
    use GeneralTrait ;
  
public function sendNotify()
{
    $user = User::find(2) ;
    //echo $user->email ;
    $user->notify(new MailNotification()) ;
}

public function SendByMail()
{
    $user = User::find(2) ;
    //echo $user->email ;
    Mail::to($user->email)->send(new WelcomeEmail($user)) ; 
}

   public function login(request $request)
    {
        $validate = Validator::make($request->all(),[
            'email' =>'required|string',
            'password'=>'required|string',
            

        ]);
        if($validate->fails()) {
            dd($validate->errors());
        }
            else{

        $user = User::where('email',$request->email)->first();
       //if(!$user||!Hash::check($request->password,$user->password)||$user->name!=$request->name)
       if(!$user)
        {
            return $this->notFoundResponse('not found this user') ;
        }
        
        if (!Hash::check($request->input('password'), $user->password))
        {
            return $this->notFoundResponse('password error') ; 
        }
        if($user->name!=$request->name)
        {
            return $this->notFoundResponse('error in your name') ;   
        }
    
        $token =$user->createToken('my-token')->plainTextToken;
        $res =[
            'user'=>$user,
            'token'=>$token,
        ];
        return $this->apiResponse($res);
    }
    }
    public function register(request $request)
    {
        $validate = Validator::make($request->all(),[
            'name' =>'required|regex:/[a-z]/',
            'email' =>'required|string|unique:users,email',
            'password'=>'required|string',
            'mobile' => 'required',
            'address' => 'required|string',
            'profile_image' => 'required|file',
            'subscription_fees'=>'required|integer',
            'notes'=>'required|string',
            'area_uuid'=>'required|exists:areas,uuid',
            'package_uuid'=>'required|exists:packages,uuid'

        ]);
        if($validate->fails()) {
            dd($validate->errors());
        }else{

            $user = User::create([
                'uuid'=>Str::uuid(),
                'name'=>$request->name ,
            'email'=>$request->email ,
            'password'=>Hash::make($request->password),
            'mobile' => $request->mobile,
            'address' => $request->address,
            'registration_method' => $request->registration_method ?: 'manual',
            'profile_image' => $request->profile_image,
            'subscription_fees' => $request->subscription_fees,
            'notes' => $request->notes,
            'area_uuid'=>$request->area_uuid,
            'package_uuid'=>$request->package_uuid
            
            ]) ;
   
     
      
        $token = $user->createToken('my-token')->plainTextToken ;
        $res = ['user'=>$user,'token'=>$token] ;
        return  $this->apiResponse($res);
    }
}
    public function logout(request $request)
    {
      //  return  auth()->user()->tokens()->delete();
      try {
        $user = auth('sanctum')->user();

        if ($user) {
            $user->tokens()->delete();
            return $this->apiResponse([], true, null, 200);
        }else {
            return $this->unAuthorizeResponse();
        }

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
    } 
   

}
