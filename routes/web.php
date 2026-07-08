<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});





Route::middleware('auth')->group(function(){


Route::get('/dashboard',[DashboardController::class,'redirect'])->name('dashboard');



Route::get('/superadmin/dashboard',[DashboardController::class,'superAdmin'])->middleware('role:SuperAdmin')->name('superadmin.dashboard');

Route::get('/admin/dashboard',[DashboardController::class,'admin'])->middleware('role:Admin')->name('admin.dashboard');
Route::get('/member/dashboard',[DashboardController::class,'member'])->middleware('role:Member')->name('member.dashboard');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


Route::middleware('role:SuperAdmin')->group(function(){

    Route::resource('companies',CompanyController::class);

});

Route::middleware(['role:SuperAdmin,Admin'])->group(function(){

Route::resource('users',UserController::class);

});


Route::middleware(['role:SuperAdmin,Admin'])->group(function(){

    Route::resource('invitations',InvitationController::class)->only([
        'index','create','store'
    ]);


});


Route::resource('urls',ShortUrlController::class)->only([
    'index','create','store'
]);




});

Route::get('/s/{code}',[ShortUrlController::class,'redirectUrl'])->name('short.redirect');

require __DIR__.'/auth.php';
