<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User ;
use App\Models\Area ;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str ;

class monitor extends Model
{
    use HasFactory;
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
    protected $fillable = [
      'uuid',
      'user_id',
      'area_id'  		
    ];
    



    public function delivery()
    {
      return $this->belongsTo(Delivery::class);
    }
     public function users()
     {
      return $this->hasMany(User::class) ;
     }


    public function user()
    {
       return $this->belongsTo(User::class,'user_id') ;

    }

    public function area()
    {
       return $this->belongsTo(Area::class,'area_id') ;

    }

    public function deliverys()
    {
        return $this->hasMany(Delivery::class) ;
    }
}
