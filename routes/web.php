<?php

use App\Http\Controllers\FamilyController;
use App\Http\Controllers\CitizenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('families.index');
});

Route::resource('families', FamilyController::class);
Route::resource('citizens', CitizenController::class);
Route::get('families/{id}/print', [FamilyController::class, 'print'])->name('families.print');
