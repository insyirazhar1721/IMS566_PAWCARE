<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OriginalController as C;
Route::get('/',[C::class,'page']);
Route::get('/{page}.html',[C::class,'page'])->where('page','[a-z-]+');
Route::get('/login',fn()=>redirect('/login.html'))->name('login');
Route::get('/dashboard',fn()=>redirect('/'.(auth()->user()?->role??'customer').'-dashboard.html'));
Route::get('/pc/state',[C::class,'state']);
Route::post('/pc/login',[C::class,'login'])->middleware('throttle:8,1');
Route::post('/pc/logout',[C::class,'logout']);
Route::post('/pc/change/{key}',[C::class,'change'])->middleware('throttle:120,1');
