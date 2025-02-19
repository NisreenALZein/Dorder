<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User ;
use Illuminate\Support\Str ;

class Admin_notification extends Model
{
    use HasFactory;

    public $incrementing = false ;
    protected $keytype = 'string' ;

/*    protected static function boot()
    {
      parent::boot() ;
      static::creating(function($model){
        $model->id= (string)Str::uuid() ;
      } );
    }*/
    protected $fillable = [
        'uuid',
        'title',
        'body',
        'user_id',
        'order_id',
        'read'				
    ];

    public function user()
    {
      return $this->belongsTo(User::class,'user_id');
    }

    public function order()
    {
      return $this->belongsTo(Order::class,'order_id');
    }
}
