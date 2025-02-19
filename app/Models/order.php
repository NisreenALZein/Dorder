<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User_general_notify ;
use App\Models\Delivery ;
use App\Models\User ;
use App\Models\Invoice ;
use App\Models\Admin_notification ;
 use App\Models\Address_Book ;
 use Illuminate\Database\Eloquent\SoftDeletes;
 use Illuminate\Support\Str ;

class order extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $incrementing = false ;
    protected $keytype = 'string' ;

    /* protected static function boot()
    {
      parent::boot() ;
      static::creating(function($model){
        $model->id= (string)Str::uuid() ;
      } );
    }*/
    protected $dates = ['deleted_at'];
    protected $fillable = [
       'uuid',
       'order',
       'status',
       'delivery_id',
       'scheduledTime',
       'estimatedTime',
       'address_d',
       'startDeliveryTime',
       'receivedTime',
       'Canceled',
       'IsVoice',
       'VoiceUrl',
       'images',
       'CancelNote',
       'user_id',
       'rate' 																	
    ];


    public function user_general_notifies()
    {
        return $this->hasmany(User_general_notify::class) ;
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class,'delivery_id') ;
    }
    
    public function user()
    {
        return $this->belongsTo(User::class,'user_id') ;
    }

    public function invoice()
    {
        return $this->hasone(Invoice::class) ;
    }

    
    public function admin_notifications()
    {
        return $this->hasmany(Admin_notification::class) ;
    }

    public function address()
    {
        return $this->belongsTo(Address_book::class,'address_id') ;
    }
    
}
