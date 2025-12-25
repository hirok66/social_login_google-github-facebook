<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;



class GoogleController extends Controller
{
    // GITHub
    public function github_redirect()
    {
        // Use stateless() for local dev
        return Socialite::driver('github')->stateless()->redirect();
    }
public function github_callback()
{
    try {
        $githubUser = Socialite::driver('github')->stateless()->user();

        // Check if email exists
        if (!$githubUser->getEmail()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'GitHub account does not provide an email.']);
        }

        // Create or get user
        $user = User::firstOrCreate(
            ['email' => $githubUser->getEmail()],
            [
                'name' => $githubUser->getName() ?? $githubUser->getNickname(),
                'password' => bcrypt('hossain@3$#%$%^$ggd12'), // optional
            ]
        );

        // Log the user in
        Auth::login($user);

        return redirect()->route('dashboard');

    } catch (Exception $e) {

        return redirect()->route('login')
            ->withErrors(['github_error' => 'GitHub login failed: ' . $e->getMessage()]);
    }
}

// GOOGLE

public function google_redirect()

    {
        // Use stateless() for local dev
        return Socialite::driver('google')->stateless()->redirect();
    }
public function google_callback()
{
    try {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Check if email exists
        if (!$googleUser->getEmail()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Google account does not provide an email.']);
        }

        // Create or get user
        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName() ?? $googleUser->getNickname(),
                'password' => bcrypt('hossain@3$#%$%^$ggd12'), // optional
            ]
        );

        // Log the user in
        Auth::login($user);

        return redirect()->route('dashboard');

    } catch (Exception $e) {
        // Handle any error (network, invalid response, etc.)
        return redirect()->route('login')
            ->withErrors(['google_error' => 'Google login failed: ' . $e->getMessage()]);
    }
}

}

