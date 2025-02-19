<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Area ;
use Illuminate\Database\Eloquent\SoftDeletes;


class city extends Model
{
    use HasFactory;
    use SoftDeletes;


    protected $dates = ['deleted_at'];
    protected $fillable = [
        'uuid'	,
        'title'
    ];

   public function areas(){
    return $this->hasMany(Area::class) ;
   }
   
}
