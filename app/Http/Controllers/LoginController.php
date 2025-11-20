<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class LoginController extends Controller
{


    public function logout(Request $request)
    {
        

        if (Auth::check()) {
            $user = Auth::user();
            $user->logged_out_at = now();
            $user->save();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login-v2'); // Redirect to login page after logout
    }

    public function showLoginForm(){
        return view('pages.login-v2');
     }

    public function login(Request $request)
    {
        // Validate login credentials
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to log in
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Prevent session fixation
            return redirect()->intended(url('dashboard/v2')); // Or any dashboard page
        }

        // If login fails
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

       
      public function handleGoogleCallback()
{
    try {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))
            ->user();

        // --- Start of modification ---

        $email = $googleUser->getEmail();

        // Check if the email domain is allowed
        if (!str_ends_with($email, '@ku.ac.ke') && !str_ends_with($email, '@students.ku.ac.ke')) {
            // If the domain is not allowed, redirect to the login page with an error
            return redirect()->route('login')->withErrors([
                'google_login' => 'Only emails with @ku.ac.ke or @students.ku.ac.ke domains are allowed to register or log in.',
            ]);
        }

        // --- End of modification ---

        // Find user by email
        $user = User::where('email', $email)->first();

        if (!$user) {
            // Create new user if not found
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $email,
                'password' => bcrypt(str()->random(16)), // dummy password
                'email_verified_at' => now(),
                'google_id' => $googleUser->getId(),
                'logged_in_at' => now(),
            ]);
        } else {
            // Update logged_in_at and google_id (optional but good practice) for existing user
            $user->update([
                'logged_in_at' => now(),
                'google_id' => $googleUser->getId(), // Sync google_id in case it's missing
            ]);
        }

        // Log the user in
        Auth::login($user);

        return redirect()->intended(url('dashboard/v2'));
    } catch (\Exception $e) {
        Log::error($e->getMessage());
        return redirect()->route('login')->withErrors([
            'google_login' => 'Google login failed: ' . $e->getMessage(),
        ]);
    }
}

        /*

        public function handleGoogleCallback()
        {
            try {
                $googleUser = Socialite::driver('google')->stateless()->user();

                // Find user by email
                $user = User::where('email', $googleUser->getEmail())->first();

                if (!$user) {
                    // If user doesn't exist, deny access
                    return redirect()->route('login-v2')->withErrors([
                        'google_login' => 'Access denied. Your email is not registered in the system. Please contact the Director or Manager to be registered.',
                    ]);
                }

                // Optional: update name, google_id, and last login timestamp
                $user->update([
                    'name' => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'logged_in_at' => now(),
                ]);

                // Log the user in
                Auth::login($user);

                return redirect()->intended(url('dashboard/v2'));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
                return redirect()->route('login')->withErrors([
                    'google_login' => 'Google login failed: ' . $e->getMessage(),
                ]);
            }
        }
        */




}
