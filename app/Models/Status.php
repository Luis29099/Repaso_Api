<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    public function plans(){
    return $this->hasMany(Plan::class);
}
public function categories(){
    return $this->hasMany(Category::class);
}
public function services(){
    return $this->hasMany(Service::class);
}
public function apointments(){
    return $this->hasMany(Apointment::class);
}
public function users(){
    return $this->hasMany(User::class);
}
public function roles(){
    return $this->hasMany(Role::class);
}
public function businesses(){
    return $this->hasMany(Business::class);
}
}
