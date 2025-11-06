<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public function category(){
    return $this->belongsTo(Category::class);
}
public function status(){
    return $this->belongsTo(Status::class);
}
public function bussiness(){
    return $this->belongsTo(Business::class);
}
public function apointments(){
    return $this->hasMany(Apointment::class);
}
}
