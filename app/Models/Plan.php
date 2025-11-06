<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    public function status(){
    return $this->belongsTo(Status::class);
}
public function bussinesses(){
    return $this->hasMany(Business::class);
}
}
