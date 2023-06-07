<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () { return view('site.home'); })->name('home');
Route::get('/about', function () { return view('site.doctor-details'); })->name('about');
Route::get('/service/diabetes', function () { return view('site.service.diabetes'); })->name('diabetes');
Route::get('/service/hypothyroidism&Pregnancy', function () { return view('site.service.hypothyroidism&Pregnancy'); })->name('hypothyroidism&Pregnancy');
Route::get('/service/diabetes&Pregnancy', function () { return view('site.service.diabetes&Pregnancy'); })->name('diabetes&Pregnancy');
Route::get('/service/polycysticOvarySyndrome', function () { return view('site.service.polycysticOvarySyndrome'); })->name('polycysticOvarySyndrome');
Route::get('/service/hirsutism', function () { return view('site.service.hirsutism'); })->name('hirsutism');
Route::get('/service/postmenopausalSyndrome', function () { return view('site.service.postmenopausalSyndrome'); })->name('postmenopausalSyndrome');
Route::get('/service/hormoneBodyache', function () { return view('site.service.hormoneBodyache'); })->name('hormoneBodyache');
Route::get('/service/burningSensationOfLimbs', function () { return view('site.service.burningSensationOfLimbs'); })->name('burningSensationOfLimbs');

