<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ParentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketAssignmentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\StatusHistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/reports/department',
    [ReportController::class,'department'])
    ->name('reports.department');

Route::get('/reports/status',
    [ReportController::class,'status'])
    ->name('reports.status');

Route::get('/reports/staff',
    [ReportController::class,'staff'])
    ->name('reports.staff');

Route::get('/reports/recent',
    [ReportController::class,'recent'])
    ->name('reports.recent');    

Route::resource('parents', ParentController::class);
Route::resource('students', StudentController::class);
Route::resource('departments', DepartmentController::class);
Route::resource('staff', StaffController::class);
Route::resource('tickets', TicketController::class);
Route::resource('ticket-assignments', TicketAssignmentController::class);
Route::resource('messages', MessageController::class);
Route::resource('status-histories', StatusHistoryController::class);