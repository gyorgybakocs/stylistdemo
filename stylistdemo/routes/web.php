<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\PersonaSettingsController;
use App\Http\Controllers\StylistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
// --- Add use statements for new controllers as needed ---
// use App\Http\Controllers\UserProfileController;
// use App\Http\Controllers\PersonaController;
// use App\Http\Controllers\StylistController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| ...
*/

Route::get('/phpinfo', function () {
    phpinfo();
});

// --- Publicly Accessible Routes ---

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');
// **Stylist App Page (Visible to guests and logged-in users)**
// **THIS ROUTE IS OUTSIDE THE 'auth' MIDDLEWARE GROUP**
Route::get('/stylist', [StylistController::class, 'index'])->name('stylist');

Route::post('/chat/async-message', [ChatController::class, 'startAsyncChat'])->name('chat.send.async');
Route::post('/chat/clear', [ChatController::class, 'clearChat'])->name('chat.clear');

// --- Authentication Flow Routes ---

// Login Routes (Guests Only)
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Registration Routes (Guests Only)
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    // Password Reset Routes... (if implemented)
});


// --- Protected Routes (Require Authentication) ---
// **ROUTES INSIDE THIS GROUP REQUIRE THE USER TO BE LOGGED IN**
Route::middleware(['auth'])->group(function () {

    // Logout Route (Authenticated Only)
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard Route
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Route to save user persona settings (LLM fine-tuning info)
    Route::post('/persona-settings', [PersonaSettingsController::class, 'storeOrUpdate'])
        ->name('persona-settings.storeOrUpdate');

    Route::post('/persona/select', [StylistController::class, 'selectPersona'])->name('persona.select');

    Route::get('/chat/conversations/', [ChatController::class, 'getAllUserChats'])->name('chat.getall');

    Route::get('/chat/conversations/{conversation:uuid}', [ChatController::class, 'loadConversation'])->name('conversations.load');

    Route::post('/upload-image', [ImageUploadController::class, 'store'])->name('upload.image');

    // --- Routes for Admin Panel Actions (Backend logic required!) ---

    // Route to save user profile settings
    // Route::post('/profile/update', [UserProfileController::class, 'update'])->name('profile.update');

    // Route to save the selected persona
    // Route::post('/persona/select', [PersonaController::class, 'select'])->name('persona.select');


    // --- Route for Stylist Image Upload (Backend logic required!) ---
    // **THIS ROUTE IS PROTECTED, ONLY AUTHENTICATED USERS CAN POST HERE**
    // Route::post('/stylist/image-upload', [StylistController::class, 'uploadImage'])->name('stylist.image.upload');


    // --- Add other authenticated user routes here ---

});
