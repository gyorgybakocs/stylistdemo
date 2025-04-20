<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;      // Use statement for the new controller
use App\Http\Controllers\Auth\RegisterController;  // Use statement for the new controller
use App\Http\Controllers\HomeController; // Example for home page
// Add use statements for your chat/image recognition controllers here

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home page (example)
Route::get('/', [HomeController::class, 'index'])->name('home'); // Or just return view(...)

// --- Authentication Routes ---

// Login Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Password Reset Routes... (if needed, add them here)

// --- Protected Routes ---
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () { // Dashboard or other landing page after login
        return view('dashboard'); // Assumes dashboard.blade.php exists
    })->name('dashboard');

    // Place your chat and image recognition routes here
    // e.g., Route::get('/chat', [ChatController::class, 'show'])->name('chat.show');
    // e.g., Route::post('/chat', [ChatController::class, 'sendMessage'])->name('chat.send');
});

// Make sure to remove the old routes pointing to your custom AuthController!
// The Route::get('/user', ...) is likely also unnecessary,
// you can access the logged-in user in views via Auth::user().