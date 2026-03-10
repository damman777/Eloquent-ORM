<?php

use App\Http\Controllers\EmployeeController;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/getall', [EmployeeController::class, 'getAllEmp']);

Route::get('/getone/{id}', [EmployeeController::class, 'getOneEmp']);

Route::get('/addemp/{name}', [EmployeeController::class, 'InsertEmp']);

Route::get('/delemp/{id}', [EmployeeController::class, 'deleteemp']);

Route::get('/updateemp/{id}', [EmployeeController::class, 'updateemp']);