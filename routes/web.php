<?php

use App\Events\NewNotificationEvent;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Test page for debugging notifications
Route::get('/test-page', function () {
    return view('test-notification');
})->name('test.page');

// Test route to manually trigger notification
Route::get('/test-notification', function () {
    $user = User::first() ?? User::factory()->make([
        'name' => 'Test User ' . rand(1, 100),
        'email' => 'test' . rand(1, 100) . '@example.com',
    ]);

    broadcast(new NewNotificationEvent($user));

    return response()->json([
        'success' => true,
        'message' => 'Notification broadcast sent!',
        'user' => $user->only(['name', 'email'])
    ]);
})->name('test.notification');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
