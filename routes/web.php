<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\DatatableController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/students/list', [StudentController::class, 'index']);

Route::get('/students/insert', [StudentController::class, 'insert']);

Route::get('/students/edit/{id}', [StudentController::class, 'edit']);

Route::post('/students/save', [StudentController::class, 'save']);

Route::post('/students/delete/{id}', [StudentController::class, 'delete']);

Route::post('/students/update/{id}', [StudentController::class, 'update']);

//-----------------------------Ajax------------------------

Route::get('students', [AjaxController::class, 'index']);

Route::get('/students/read-data', [AjaxController::class, 'readData']);

Route::post('/students/store', [AjaxController::class, 'store']);

Route::post('/students/destroy', [AjaxController::class, 'destroy']);

Route::get('/students/edit', [AjaxController::class, 'edit']);

Route::post('/students/update', [AjaxController::class, 'update']);

Route::get('/students/pagination', [AjaxController::class, 'pagination']);

Route::get('/students/page/ajax', [AjaxController::class, 'studentPage']);

Route::get('/datatable', [DatatableController::class, 'index']);
