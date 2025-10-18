<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\UserController;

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

Route::get('/', function () {
	return view('welcome');
});

// Unified dashboard redirect
Route::get('/dashboard', function () {
	$user = auth()->user();
	if (!$user) return redirect()->route('login');
	return match($user->role) {
		'admin' => redirect()->route('dashboard.admin'),
		'owner' => redirect()->route('dashboard.owner'),
		default => redirect()->route('dashboard.housekeeper'),
	};
})->middleware('auth')->name('dashboard');

Route::middleware(['auth'])->group(function () {
	Route::get('/dashboard/admin', function () {
		return view('dashboard.admin');
	})->name('dashboard.admin')->middleware('role:admin');

	Route::get('/dashboard/owner', function () {
		return view('dashboard.owner');
	})->name('dashboard.owner')->middleware('role:admin,owner');

	Route::get('/dashboard/housekeeper', function () {
		return view('dashboard.housekeeper');
	})->name('dashboard.housekeeper')->middleware('role:housekeeper');

	// Admin + Owner
    Route::middleware('role:admin,owner')->group(function () {
        Route::resource('properties', PropertyController::class);
        Route::resource('rooms', RoomController::class);
        Route::resource('tasks', TaskController::class);
        Route::resource('assignments', AssignmentController::class)->except(['show']);
    });

    // Calendar - available to all authenticated users (housekeepers see their own)
    Route::get('calendar', [AssignmentController::class, 'calendar'])->name('calendar');

    // Admin only activity logs
    Route::get('activity', [ActivityLogController::class,'index'])->name('activity.index')->middleware('role:admin');

    // Admin users
    Route::get('users', [UserController::class,'index'])->name('users.index')->middleware('role:admin');

    // Housekeeper checklist
    Route::resource('checklists', ChecklistController::class)->only(['index','store','show','update']);
});

require __DIR__.'/auth.php';
