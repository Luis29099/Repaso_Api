<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customization extends Model
{
        protected $fillable = ['abreviatura', 
    'description',
    'group'];

//listas blancas
    protected $allowIncluded = ['bussiness' ];
    protected $allowFilter = ['id', 'abreviatura'];  
    protected $allowSort = ['id', 'abreviatura'];
    public function bussiness(){
    return $this->belongsTo(Business::class);
}
}
