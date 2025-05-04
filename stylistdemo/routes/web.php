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

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/stylist', [StylistController::class, 'index'])->name('stylist');
Route::get('/wardrobe', [StylistController::class, 'wardrobe'])->name('wardrobe');
Route::post('/chat/async-message', [ChatController::class, 'startAsyncChat'])->name('chat.send.async');
Route::post('/chat/clear', [ChatController::class, 'clearChat'])->name('chat.clear');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});


Route::middleware(['auth'])->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::post('/persona-settings', [PersonaSettingsController::class, 'storeOrUpdate'])
        ->name('persona-settings.storeOrUpdate');
    Route::post('/persona/select', [StylistController::class, 'selectPersona'])->name('persona.select');
    Route::get('/chat/conversations/', [ChatController::class, 'getAllUserChats'])->name('chat.getall');
    Route::get('/chat/conversations/{conversation:uuid}', [ChatController::class, 'loadConversation'])->name('conversations.load');
    Route::post('/upload-image', [ImageUploadController::class, 'store'])->name('upload.image');
});
