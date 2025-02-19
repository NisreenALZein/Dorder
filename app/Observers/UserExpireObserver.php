<?php

namespace App\Observers;
use App\Models\User ;
use carbonCarbon ;

class UserExpireObserver
{
     /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    { 
     $user = Auth::user() ;
        if($user)
        {
            $create = $user->created_at ;
            $formate = $create->format('d/m/y') ;
              $user->Expire = $formate->addDays('30')  ;
                $user->save() ;
            
        }
    }
}
