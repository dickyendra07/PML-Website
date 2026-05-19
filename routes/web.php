<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::view('/services/babe-studies', 'pages.services.babe-studies')->name('services.babe-studies');
Route::view('/services/clinical-trial', 'pages.services.clinical-trial')->name('services.clinical-trial');
Route::view('/services/contract-analysis', 'pages.services.contract-analysis')->name('services.contract-analysis');
Route::view('/services/regulatory-consultation', 'pages.services.regulatory-consultation')->name('services.regulatory-consultation');
Route::view('/services', 'pages.services')->name('services.index');
Route::view('/about-us', 'pages.about')->name('about');
