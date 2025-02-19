<?php

namespace App\Observers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\Monitor;
use App\Models\User;

use App\Models\Admin_notification ;
use Illuminate\Support\Str ;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    { 
        $area_id  = User::where('id', $order->user_id)->value('area_id') ;
        $monitors = Monitor::where('area_id',$area_id)->pluck('user_id')->toArray() ;
        $monitor  = Monitor::where('area_id', $area_id)->value('id') ;
  
     echo $order->user_id ;
      /*  if( count($monitors)>=1)
        {

         foreach($monitors as $m)
         {
           
         $not = Admin_notification::create([
            'uuid'=>Str::uuid() ,
            'title'=>'تم ارسال طلب الى منطقتك',
            'body'=>'######## ',
            'user_id'=>$m,
            'order_id'=>$order->id,
            'read'=>'1',
         ]) ;
         }
        }
        else{
        
            $not = Admin_notification::create([
                'uuid'=>Str::uuid() ,
                'title'=>'تم ارسال طلب الى منطقتك',
                'body'=>'######## ',
                'user_id'=>$monitor ,
                'order_id'=>$order->id,
                'read'=>'1',
             ]) ;
        }*/
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
