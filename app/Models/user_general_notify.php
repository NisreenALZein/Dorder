<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User ;
use App\Models\Order ;
use Illuminate\Support\Str ;

class user_general_notify extends Model
{
    use HasFactory;
    public $incrementing = false ;
    protected $keytype = 'string' ;

    protected static function boot()
    {
      parent::boot() ;
      static::creating(function($model){
        $model->id= (string)Str::uuid() ;
      } );
    }
    protected $fillable = [
      'uuid',
      'title',
      'desc',
      'order_id'  ,					
      'user_id'  	,
      'read'			
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id') ;
    }

    public function order()
    {
        return $this->belongsTo(Order::class,'order_id') ;
    }

}
