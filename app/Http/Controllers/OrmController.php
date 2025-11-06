<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Apointment;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;

class OrmController extends Controller
{
    public function consulta(){
        // $User=Status::find(1);
        //  return $User->plans;
        //  $User=User::find(1);
        //  return $User->category;
        //  $User=Role::find(1);
        //  return $User->status;
         $apointment=Apointment::find(1);
         return $apointment->user;
    }
     
}
