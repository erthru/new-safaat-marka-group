<?php

use App\Http\Controllers\BackupDbController;
use App\Http\Controllers\ClearCacheController;
use App\Http\Controllers\MigrateController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/skk', 'landing.skk')->name('skk');
Route::view('/mba', 'landing.mba')->name('mba');

Route::get('/do-migrations', [MigrateController::class, 'run']);

Route::get('/do-backup', [BackupDbController::class, 'run']);

Route::get('/do-clear-cache', [ClearCacheController::class, 'run']);
