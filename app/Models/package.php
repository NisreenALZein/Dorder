<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User ;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str ;

class package extends Model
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
    }
*/
    protected $dates = ['deleted_at'];
    protected $fillable = [
       'uuid',
       'title',
       'image',
       'count_of_order',
       'package_price',
       'order_price' 					
    ];

    public function users()
    {
        return $this->hasmany(User::class,'user_id') ;
    }
}
