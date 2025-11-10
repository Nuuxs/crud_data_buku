<?php

use App\Http\Controllers\AuthManualController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('login');
// });


Route::middleware(['auth'])->group(function(){

    route::resource('kategori', controller: KategoriController::class) ;
    route::resource('penerbit', controller: PenerbitController::class) ;
    route::resource('buku', controller: BukuController::class) ;

});






// route untuk login logout

Route::get('/', [AuthManualController::class, 'index'])->name ('login');
Route::post('/loginproses', [AuthManualController::class, 'loginProses'])->name ('loginProses');
Route::post('/logout', [AuthManualController::class, 'logout'])->name ('logout');
