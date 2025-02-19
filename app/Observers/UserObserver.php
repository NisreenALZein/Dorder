<?php

namespace App\Observers;
use Illuminate\Support\Facades\Auth ;
use App\Models\User ;
use App\Models\Package ;



class UserObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    { 
     $user = Auth::user() ;
        if($user)
        {
            $package = Package::where('uuid',$package_uuid)->first() ;
            
            if($package){
              $user->active = 1  ;
                $user->save() ;
            }
        }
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


