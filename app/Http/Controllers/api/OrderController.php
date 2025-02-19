<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Trait\UploadVoice ;

class OrderController extends Controller
{
 use UploadVoice ;

    public function send_order(Request $request){
        if($request->isMethod('post')){
            $date_name  = date('1') ;
            $lookForDay = Work_time::where('dateName',$date_name)->first() ;
            if(isset($lookForDay)){
                if($this->BetweenTimes($lookForDay->FromTime,$lookForDay->ToTime) == true){
                    $user = $request->user() ;
                    if($user->active == 1){
                        $uuid = Str::uuid()->tostring() ;
                        if(isset($request->scheduledTime)){ $scheduling = $request['scheduledTime'];  $status = 'inProgress'; } else{ $scheduling = null ; }
                        if(!empty($request->address)){
                            $address = Address_book::where('address',$request->address)->first() ;
                            $address_id = $address->id ;
                        }    else{ 
                            $address = $user->address ; 
                            $add = Address_book::where('address',$address)->first() ;
                            if($dd){
                                $address_id = $add->id ;
                            }else{
                                $request->validate([
                                    'address' => 'required|string'
                                ]);
                            }
                        }

                        // upload images 
                        if($request->file('images')){
                            $images = $request->images ; 
                            $i = 0 ;
                            $imageList = [] ;
                            foreach($images as $img){
                               if($i>3){break ;}else{

                            $imageList = $this->upload($img ,'images') ;
                            $i++ ;
                               }
                            }
                            $imageList = json_encode($imageList) ;
                        }else{ $imageList = "" ;}

                        // Voice Upload 
                        if($request->file('voice')){
                            $request->validate([
                                'voice' => 'required|file|mimes:mp3,wav,ogg|max:2048'
                            ]);

                            $voice_url = $this->UploadVoice($request,'voices') ;
                          $isVoice = true ;
                            
                        }else{
                            $voice_url = "";
                            $isVoice = false;
                        }

                        // Create Order

                        $Order = [
                            'order'=> htmlspecialchars($request['order']),
                            'status' => $status,
                            'uuid'=> $uuid,
                            'delivery_id'=> Null,
                            'scheduledTime'=> $scheduling,
                            'estimatedTime'=> '',
                            'address_id'=> $address_id,
                            'startDeliveryTime'=> '',
                            'receivedTime'=> '',
                            'user_id'=> $user->id,
                            'IsVoice' => $isVoice,
                            'VoiceUrl' => $voice_url,
                            'images' => $ImageList
                        ];
                        $CreateOrder = Order::create($Order);
                        $tokens = [] ;
                        $customer = Customer_token::where('user_id',$user->id)->select('token')->get() ;
                        foreach($customer as $c){
                            array_push($tokens,$c->token) ;
                        }

                        $title = 'طلب جديد';
                        $message = "لقد تمت إضافة طلب جديد لك";
                             
                        $content = [
                            'title'=>$title ,
                            'body'=>$message,
                            
                        ] ;
                       $this->HandelDataAndSendNotify($tokens ,$content) ;

                       $ok = AdminNotification::create(['title' => 'طلب جديد','body' => 'هنالك طلب جديد','order_id' => $Order->id,'user_id'=>$order->user_id ]);

                       return $this->apiResponse($CreateOrder,true,null,200);
                    }else{
                        return $this->apiResponse("",false,"UnActive",409);
                    }
                }else{
                    return $this->apiResponse("",false,'لا يمكنك الطلب خارج أوقات العمل..',403);
                }
            }else{
                return $this->apiResponse("",false,'Get Method Not Allowed ',403);
            }
        }

    }

    public function CompleteDelivery(Request $request){

        
    }

}
