<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User ;
use App\Models\Area ;
use App\Models\Monitor;
use App\Models\Order ;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str ;

class delivery extends Model
{
    use HasFactory;
    use SoftDeletes;

  /*  public $incrementing = false ;
    protected $keytype = 'string' ;

    protected static function boot()
    {
      parent::boot() ;
      static::creating(function($model){
        $model->id= (string)Str::uuid() ;
      } );
    }*/
    protected $dates = ['deleted_at'];
    protected $fillable = [
       'uuid',
       'user_id',
       'area_id',
       'monitor_id' 			
    ];



    public function users()
    {
      return $this->belongsTo(User::class,'user_id') ;
    }

    public function area()
    {
        return $this->belongsTo(Area::class,'area_id') ;
    }
    
    public function monitor()
    {
        return $this->belongsTo(Monitor::class,'monitor_id') ;
    }
     
   public function orders()
   {
    return $this->hasmany(Order::class);
   } 

   public function invoice()
   {
    return $this->hasone(Invoice::class) ;
   }
}
