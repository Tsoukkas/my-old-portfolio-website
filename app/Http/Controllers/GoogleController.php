<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use Illuminate\Support\Facades\Log;

class GoogleController extends Controller
{
    /**
     * Ανακατεύθυνση στη σελίδα login της Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Επεξεργασία callback από Google login
     */
    public function handleGoogleCallback()
    {
        try {
            // Προσθήκη stateless() για την αποφυγή προβλημάτων με sessions
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Αναζήτηση χρήστη με google_id
            $user = User::where('google_id', $googleUser->id)->first();

            if ($user) {
                Auth::login($user);
                // Αλλαγή από 'home' σε '/' (αρχική σελίδα)
                return redirect()->intended('/');
            } else {
                // Αν δεν υπάρχει, δημιουργία ή ενημέρωση χρήστη με βάση το email
                $user = User::updateOrCreate(
                    ['email' => $googleUser->email],
                    [
                        'name' => $googleUser->name,
                        'google_id' => $googleUser->id,
                        'password' => encrypt('123456dummy')
                    ]
                );
                Auth::login($user);
                // Αλλαγή από 'home' σε '/' (αρχική σελίδα)
                return redirect()->intended('/');
            }
        } catch (Exception $e) {
            // Καταγραφή του σφάλματος
            Log::error('Google login failed: ' . $e->getMessage());
            // Αλλαγή από '/login' σε '/signin' αν χρησιμοποιείς custom signin route
            return redirect('/signin')->with('error', 'Google login failed: ' . $e->getMessage());
        }
    }
}
