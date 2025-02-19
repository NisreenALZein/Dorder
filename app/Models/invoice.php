<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Delivery ;
use App\Models\Order ;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str ;

class invoice extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $incrementing = false ;
    protected $keytype = 'string' ;

    protected static function boot()
    {
      parent::boot() ;
      static::creating(function($model){
        $model->id= (string)Str::uuid() ;
      } );
    }
    protected $dates = ['deleted_at'];
    protected $fillable = [
       'uuid',
       'content',
       'quantity',
       'price',
       'total',
       'deliver_id',
       'order_id' 							
    ];

    public function delivery()
{
    return $this->belongsTo(Delivery::class,'delivery_id') ;
}

public function order()
{
    return $this->belongsTo(Order::class,'order_id') ;
}



}
