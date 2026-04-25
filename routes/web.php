<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;

Route::get('/', function () {
    return view('welcome');
});

//Redirect on the employee list page bydefault
Route::get('/', [EmployeeController::class, 'index']);
// Employee CRUD
Route::resource('employees', EmployeeController::class);

// Leave Routes
Route::get('leaves', [LeaveController::class, 'index'])->name('leaves.index');//getting leaves data route
Route::get('leaves/apply', [LeaveController::class, 'create'])->name('leaves.create');//applying the leave data route
Route::post('leaves/store', [LeaveController::class, 'store'])->name('leaves.store');//storeing the employee leaves data route

// Admin Actions
Route::patch('leaves/{leave}/status', [LeaveController::class, 'updateStatus'])->name('leaves.updateStatus');//for updating the status either it Approve / Reject Leave Requests data route