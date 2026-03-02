<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use phpDocumentor\Reflection\DocBlock\Tags\Author;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [AuthorController::class, 'index']);
Route::get('/authors/create', [AuthorController::class, 'add'])->name('authors.create');
Route::post('/authors/create', [AuthorController::class, 'create']);
Route::get('/authors/show/{id}', [AuthorController::class, 'show'])->name('authors.show');
Route::get('/authors/edit/{id}', [AuthorController::class, 'edit'])->name('authors.edit');
Route::post('/authors/edit/{id}', [AuthorController::class, 'update'])->name('authors.update');
Route::get('/authors/delete/{id}', [AuthorController::class, 'delete'])->name('authors.delete');
Route::post('/authors/delete/{id}', [AuthorController::class, 'remove'])->name('authors.remove');
