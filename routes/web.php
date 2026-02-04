<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InvitationController;

Route::get('/login', fn()=>view('auth.login'))->name('login');
Route::post('/login',[AuthenticatedSessionController::class,'store']);
Route::post('/logout',[AuthenticatedSessionController::class,'destroy'])->middleware('auth');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::get('/short-urls',[ShortUrlController::class,'index']);
    Route::get('/short-url/create',[ShortUrlController::class,'create']);
    Route::post('/short-url',[ShortUrlController::class,'store']);

    Route::get('/invite-client',[InvitationController::class,'showClientForm']);
    Route::post('/invite-client',[InvitationController::class,'inviteClient']);

    Route::get('/invite-user',[InvitationController::class,'showUserForm']);
    Route::post('/invite-user',[InvitationController::class,'inviteUser']);
});

Route::get('/', fn()=>auth()->check()?redirect()->route('dashboard'):redirect()->route('login'));

Route::get('/s/{code}', function($code){
    $url = App\Models\ShortUrl::where('short_code',$code)->firstOrFail();
    return redirect($url->original_url);
});
