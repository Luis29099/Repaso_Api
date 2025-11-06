<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\ApointmentController;
use App\Http\Controllers\BusinessController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
 Route::get('agendas', [AgendaController::class,'index'])->name('api.v1.agendas.index');
 Route::post('agendas', [AgendaController::class,'store'])->name('api.v1.agendas.store');
 Route::get('agendas/{agenda}', [AgendaController::class,'show'])->name('api.v1.agendas.show');
 
 Route::get('apointments', [ApointmentController::class,'index'])->name('api.v1.apointments.index');
 Route::post('apointments', [ApointmentController::class,'store'])->name('api.v1.apointments.store');
 Route::get('apointments/{apointment}', [ApointmentController::class,'show'])->name('api.v1.apointments.show');

  Route::get('businesses', [BusinessController::class,'index'])->name('api.v1.businesses.index');
 Route::post('businesses', [BusinessController::class,'store'])->name('api.v1.businesses.store');
 Route::get('businesses/{business}', [BusinessController::class,'show'])->name('api.v1.businesses.show');


Route::get('categories', [BusinessController::class,'index'])->name('api.v1.categories.index');
 Route::post('categories', [BusinessController::class,'store'])->name('api.v1.categories.store');
 Route::get('categories/{category}', [BusinessController::class,'show'])->name('api.v1.categories.show');