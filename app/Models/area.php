<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User ;
use App\Models\Monitor;
use App\Models\Delivery ;
use App\Models\City ;
use App\Models\Address_book ;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str ;

class area extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $incrementing = false ;
    protected $keytype = 'string' ;

  /*  protected static function boot()
    {
      parent::boot() ;
      static::creating(function($model){
        $model->id= (string)Str::uuid() ;
      } );
    }*/
    protected $dates = ['deleted_at'];
    protected $fillable =[
       'uuid',
       'title',
       'city_id' 		
    ] ;
    
   public function city(){
    return $this->belongsTo(City::class,'city_id') ;
   }

    public function users()
    {
        return $this->hasMany(User::class,'user_id') ;
    }

    public function monitors() 
    {
        return $this->hasMany(Monitor::class) ;
    }

    public function deliverys()
    {
        return $this->hasMany(Delivery::class) ;
    }
     

    public function address_book()
    {
        return $this->hasMany(Address_book::class) ;
    }
}
