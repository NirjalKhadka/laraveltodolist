<?php
use App\Http\Controllers\todosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [todosController::class,'index'])->name("todo.home");

Route::get('/create', function () {
    return view('create');
})->name("todo.create");
//edit todo route
Route::get('/edit/{id}',[todosController::class,'edit'] )->name("todo.edit");

//delete todo route
Route::get('/delete/{id}', [todosController::class,'delete'])->name("todo.delete");


//create todo route
Route::post('/create', [todosController::class,'store'])->name("todo.store");


//update tdo route
Route::post('/update', [todosController::class,'updateData'])->name("todo.updateData");
