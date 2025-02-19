<?php

namespace App\Http\Controllers\api;

use App\Events\OrderNotify;
use App\Http\Controllers\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Traits\FireBase;
use App\Http\Traits\FireBaseTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    use ApiResponseTrait,FireBaseTrait,FireBase;

    

    public function sendOrder(Request $request){
        if($request->isMethod('post')){
            $DayName = date('l');
            $LookForDay = WorkTimes::where('dateName',$DayName)->first();
            if(isset($LookForDay)){
                if($this->BetweenTimes($LookForDay->FromTime,$LookForDay->ToTime) == true){
                    $userData = $request->user();
                    if($userData->active == 1){
                        $uuid = Str::uuid()->toString();
                        if(isset($request->scheduledTime)){$scheduling = $request['scheduledTime']; $status = 'inProgress'; }else{ $scheduling = null;$status = 'waiting';}
                        if(!empty(trim($request['address']))){ $address = $request['address']; }else{ $address = $userData->address;}

                        /* ################################ */
                        // Upload Images And Get Url
                        $ImageList = [];
                        if($request->file('images')){
                            $i=0;
                            foreach ($request->images as $img){
                                if($i > 3) break;
                                $date = date('Y-m-d');
                                $logo = 'Dexter-'.$date.'-'.rand(0,9999999).'.' . $img->extension();
                                $img->move(('images/order/'.$date), $logo);
                                $ImageUrl = secure_url('/images/order/'.$date.'/'. $logo);
                                array_push($ImageList,$ImageUrl);
                                $i++;
                            }
                            $ImageList = json_encode($ImageList);
                        }else{
                            $ImageList = "";
                        }
                        // Upload VoiceClip And Get Url
                        if($request->file('voice')){
                            $date = date('Y-m-d');
                            $request->validate([
                                'voice' => 'max:10000'
                            ]);
                            $Sound = 'Dexter-Voice-'.time() . '.' . $request->voice->extension();
                            $request->voice->move(('voices/'.$date), $Sound);
                            $Voice = secure_url('/voices/'.$date.'/'. $Sound);
                            $isVoice = true;
                        }else{
                            $Voice = "";
                            $isVoice = false;
                        }
                        /* ################################ */


                        $Order = [
                            'order'=> htmlspecialchars($request['order']),
                            'status' => $status,
                            'uuid'=> $uuid,
                            'delivery_id'=> Null,
                            'scheduledTime'=> $scheduling,
                            'estimatedTime'=> '',
                            'address'=> htmlspecialchars($address),
                            'startDeliveryTime'=> '',
                            'receivedTime'=> '',
                            'user_id'=> $userData->id,
                            'IsVoice' => $isVoice,
                            'VoiceUrl' => $Voice,
                            'images' => $ImageList
                        ];
                        $CreateOrder = Order::create($Order);


                        $tokens = [];
                        $Customer = CustomerToken::whereUserId($userData->id)->select('token')->get();
                        foreach ($Customer as $customer) {
                            array_push($tokens, $customer->token);
                        }

                        $title = 'طلب جديد';
                        $message = "لقد تمت إضافة طلب جديد لك";

                        // Send To FireBase
                        // For User
                        $TheData = ['title'=>$title ,'body'=>$message,'click_action' =>'FLUTTER_NOTIFICATION_CLICK'];
                        $MessageObject = [
                            'Message' => $title,
                            'GeneralText' => $message,
                            'Order' => $CreateOrder,
                            "click_action" => 'orderUpdate',
                            'user_updated_info' => ""
                        ];
                        $SendNotifY = $this->HandelDataAndSendNotify($tokens,$MessageObject,$TheData,'orderUpdate');
                        $SaveNotify = UserGeneralNotify::create(['title'=>$title,'desc'=>$message,'user_id'=>$userData->id,'order_id'=>$CreateOrder->id]);

                        $SendOrderNotify =  event(new OrderNotify(
                            $title,
                            'لقد تمت إضافة طلب جديد',
                            $CreateOrder->id,
                            $CreateOrder->order,
                            $CreateOrder->TheUser->name,
                            2,
                            null,
                            $CreateOrder->TheUser->area_id
                        ));
                        $ok = AdminNotification::create(['title' => 'طلب جديد','body' => 'هنالك طلب جديد','order_id' => $CreateOrder->id,'user_id' =>$CreateOrder->user_id ]);


/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



                        return $this->apiResponse($CreateOrder,true,null,200);
                    }else{
                        return $this->apiResponse("",false,"UnActive",409);
                    }
                }else{
                    return $this->apiResponse("",false,'لا يمكنك الطلب خارج أوقات العمل',403);
                }

            }else{
                return $this->apiResponse("",false,'لا يمكنك الطلب خارج أوقات العمل..',403);
            }

        }else{
            return $this->apiResponse("",false,'Get Method Not Allowed ',403);
        }

    }


    public function CompleteDelivery(Request $request){
        if(isset($request['OrderId'])){

            ############################
            $CreateOrder = Order::find($request['OrderId']);
            $User = $CreateOrder->TheUser;
            $now = date('Y-m-d h:i:s'); // Start Time
            ############################

            // Save Order Invoice
            if(isset($request->orderdata)){
                $Save_Invoice = $this->OrderInvoice(json_encode($request->orderdata));
            }

            $CreateOrder->update(['status'=>'completed','receivedTime'=>$now]);
            AdminNotification::create([
                'title'=>'تحديث طلب'	,
                'body'=>'تم تسليم الطلب الخاص بالمشترك'	.$CreateOrder->TheUser->name.' بشكل صحيح',
                'order_id'=> $CreateOrder->id,
                'user_id'=>null
            ]);

            $title = "تم تحديث الطلب";
            $message = "لقد تم استلام الطلب الخاص بك بشكل صحيح لاتتردد بالطلب نحن بخدمتك  ";
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            // Get Tokens
        
            $tokens = [];
            $Customer = CustomerToken::whereUserId($CreateOrder->user_id)->select('token')->get();
            foreach ($Customer as $customer) {
                array_push($tokens, $customer->token);
            }

            // Send To FireBase
            // For User
            $TheData = ['title' => $title, 'body' => $message, 'click_action' => 'FLUTTER_NOTIFICATION_CLICK'];
            $MessageObject = [
                'Message' => $title,
                'GeneralText' => $message,
                'Order' => $CreateOrder,
                "click_action" => 'orderUpdate',
                'user_updated_info' => ""
            ];
            $SendNotifY = $this->HandelDataAndSendNotify($tokens, $MessageObject, $TheData, 'orderUpdate');
            $SaveNotify = UserGeneralNotify::create(['title' => $title, 'desc' => $message, 'user_id' => $CreateOrder->user_id, 'order_id' => $CreateOrder->id]);



            /* ######################################################################################################## */

            $title = "تم  تسليم الطلب";
            $message = "شكراً لك فقد تمت مصادقة التسليم بشكل صحيح  وتم استلام الطلب بشكل كامل";
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            // Get Tokens
          
            $tokens = [];
            $Customer = CustomerToken::whereUserId($CreateOrder->delivery_id)->select('token')->get();
            foreach ($Customer as $customer) {
                array_push($tokens, $customer->token);
            }

            // Send To FireBase
            // For User
            $TheData = ['title' => $title, 'body' => $message, 'click_action' => 'orderUpdate'];
            $MessageObject = [
                'Message' => $title,
                'GeneralText' => $message,
                'Order' => $CreateOrder,
                "click_action" => 'orderUpdate',
                'user_updated_info' => ""
            ];
            $SendNotifY = $this->HandelDataAndSendNotify($tokens, $MessageObject, $TheData, 'orderUpdate');
            $SaveNotify = UserGeneralNotify::create(['title' => $title, 'desc' => $message, 'user_id' => $CreateOrder->user_id, 'order_id' => $CreateOrder->id]);

            $SendOrderNotify =  event(new OrderNotify(
                'تم تسليم الطلب',
                ' لقد تم تسليم الطلب بشكل سليم',
                $CreateOrder->id,
                $CreateOrder->order,
                $CreateOrder->TheUser->name,
                1,
                null,
                $CreateOrder->TheUser->area_id
            ));

            // todo Add Invoice to order [ Save ]

            return $this->apiResponse($CreateOrder,true,'Order Completed',200);
        }else{
            return $this->apiResponse([],false,'OrderId Required ',403);
        }
    }

    
    // Function Helper
    public function DiffTimeDexter($TheStart,$TheEnd) : int{
        $start =  new \DateTime($TheEnd);
        $end =new \DateTime($TheStart);
        $diff = $end->diff($start);

        $daysInSecs = $diff->format('%r%a') * 24 * 60 * 60;
        $hoursInSecs = $diff->h * 60 * 60;
        $minsInSecs = $diff->i * 60;

        $seconds = $daysInSecs + $hoursInSecs + $minsInSecs + $diff->s;
        if($start < $end){
            $seconds = "-".$seconds;
        };
        return $seconds;

    }

    public function BetweenTimes($startTime,$endTime){
        $currentTime = strtotime(date('H:i'));
        $startTime = strtotime($startTime);
        $endTime = strtotime($endTime);

        if (
            (
                $startTime < $endTime &&
                $currentTime >= $startTime &&
                $currentTime <= $endTime
            ) ||
            (
                $startTime > $endTime && (
                    $currentTime >= $startTime ||
                    $currentTime <= $endTime
                )
            )
        ) {
            return true;
        } else {
            return false;
        }
    }


}
