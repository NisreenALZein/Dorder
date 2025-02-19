<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User ;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str ;

class rate_service extends Model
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
        'user_id',
        'rate',
        'review'	,
        'services_id'				
    ];

    public function users()
    {
       return  $this->belongsTo(User::class,'user_id') ;
    }
}
