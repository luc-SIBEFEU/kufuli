<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class EmailVerificationController extends Controller
{
    // Page "vérifiez votre boîte mail" affichée tant que le compte n'est pas confirmé
    public function notice(Request $request)
    {
        if ($request->user()?->hasVerifiedEmail()) {
            return redirect()->route('client.profile');
        }

        return view('auth.verify-email');
    }

    // Traite le clic sur le lien signé envoyé par email
    public function verify(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('client.profile')->with('success', 'Votre adresse email est déjà confirmée.');
        }

        $request->fulfill();

        return redirect()->route('client.profile')->with('success', 'Votre adresse email a bien été confirmée. Bienvenue chez Kufuli !');
    }

    // Renvoie un nouveau lien de vérification (limité à 1 essai / minute)
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('client.profile');
        }

        $key = 'verify-email:'.$request->user()->id;

        if (RateLimiter::tooManyAttempts($key, 1)) {
            return back()->withErrors(['email' => 'Merci de patienter avant de redemander un email de confirmation.']);
        }
        RateLimiter::hit($key, 60);

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Un nouveau lien de confirmation vient de vous être envoyé.');
    }
}
