<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Package ;
use App\Models\Address_book ;
use App\Models\Area ;
use App\Models\User_general_notify ;
use App\Models\Rate_service ;
use App\Models\Order ;
use App\Models\Delivery ;
use App\Models\Contact_us ;
use App\Models\Admin_notification ;
use App\Models\Customer_token ;
use App\Models\Monitors ;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str ;
use App\Models\Token_device;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use SoftDeletes;

   /* public $incrementing = false ;
    protected $keytype = 'string' ;

    protected static function boot()
    {
      parent::boot() ;
      static::creating(function($model){
        $model->id= (string)Str::uuid() ;
      } );
    }*/

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'users';

    protected $fillable = [
        'uuid',
        'name',
        'email',
        'password',
        'mobile',
        'package_id',
        'profile_image',
        'subscription_fees',
        'address',
        'notes',
        'type',
        'active',
        'Expire',
        'area_id',
       	'package_id '
    ];

     /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    
public function monitor()
{
   return $this->belongsTo(Monitor::class) ;
}

    public function token_devices() 
    {
        return $this->hasMany(Token_device::class) ;
    }


public function package()
{
    return $this->belongsTo(Package::class,'package_id');
}

public function address()
{
    return $this->hasMany(Address_book::class,'address_id') ;

}

public function area()
{
    return $this->belongsTo(Area::class,'area_id');
}

public function user_general_notifies()
{
    return $this->hasMany(User_general_notify::class) ;
}

public function rate_service()
{
    return $this->hasOne(Rate_service::class) ;
}

public function orders()
{
    return $this->hasMany(Order::class) ;
}

public function deliverys()
{
    return $this->hasMany(Delivery::class) ;
}

public function contact_us()
{
    return $this->hasMany(Contact_us::class) ;
}

public function admin_notifications()
{
    return $this->hasMany(Admin_notification::class) ;
}


public function address_book()
{
    return $this->hasMany(Address_book::class) ;
}

public function customer_token()
{
    return $this->hasOne(Customer_token::class) ;
}

public function monitors() 
{
    return $this->hasMany(Monitor::class) ;
}

   
}
