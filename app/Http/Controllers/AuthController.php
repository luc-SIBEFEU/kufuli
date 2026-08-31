<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Identifiants incorrects.'])->onlyInput('email');
        }

        $user = Auth::user();

        if (! $user->isAdmin() && ! $user->isActive()) {
            Auth::logout();
            return back()->withErrors(['email' => 'Votre compte a été suspendu.']);
        }

        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return redirect()->intended(route('client.profile'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'domicile' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'domicile' => $data['domicile'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'client',
            'statut' => 'actif',
        ]);

        // Email de bienvenue au client + notification à l'administration.
        // On n'échoue jamais l'inscription si l'envoi d'email rencontre un souci : on log seulement.
        try {
            Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
        } catch (\Throwable $e) {
            Log::warning('Email de bienvenue non envoyé', ['user_id' => $user->id, 'message' => $e->getMessage()]);
        }

        try {
            Mail::to(explode(',', config('kufuli.admin_notification_email')))
                ->send(new \App\Mail\AdminNewClientMail($user));
        } catch (\Throwable $e) {
            Log::warning('Notification admin (inscription) non envoyée', ['user_id' => $user->id, 'message' => $e->getMessage()]);
        }

        // Email de confirmation d'adresse : tant qu'il n'est pas validé, le client ne peut
        // pas accéder à son espace (voir middleware "verified" sur les routes /client/*).
        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::warning("Email de vérification non envoyé", ['user_id' => $user->id, 'message' => $e->getMessage()]);
        }

        Auth::login($user);

        return redirect()->route('verification.notice');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
