<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; // Make sure your User model is correctly referenced
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth; // Needed to log in the user after registration
use Illuminate\Auth\Events\Registered; // Event to dispatch after registration

class RegisterController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        return view('auth.register'); // Assumes 'resources/views/auth/register.blade.php' exists
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // 1. Validate the incoming request
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // 'confirmed' needs a 'password_confirmation' field in the form
        ]);

        if ($validator->fails()) {
            return redirect('register') // Redirect back to register form
            ->withErrors($validator) // Send errors back
            ->withInput(); // Send old input back
        }

        // 2. Create the new user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. Dispatch the Registered event
        event(new Registered($user));

        // 4. Log the user in
        Auth::login($user);

        // 5. Redirect to the dashboard (or other intended page)
        return redirect('/dashboard'); // Adjust the redirect target if needed
    }
}
