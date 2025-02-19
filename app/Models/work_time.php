<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str ;

class work_time extends Model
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
    }
*/
    protected $dates = ['deleted_at'];
    protected $fillable = [
      'uuid',
      'dateName',
      'FromTime' ,
      'ToTime' 				
    ];
}
