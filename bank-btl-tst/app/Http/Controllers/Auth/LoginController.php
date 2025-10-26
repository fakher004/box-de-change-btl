<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Affiche le formulaire de connexion
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
    
        return view('auth.login'); // ou le chemin vers ta vue login
    }
    /**
     * Gère la tentative de connexion
     */
    public function login(Request $request)
    {
        // Valider les données d'entrée
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Tenter l'authentification avec les identifiants fournis
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            // Authentification réussie
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }

        // Authentification échouée
        return back()->withErrors([
            'username' => 'Nom d\'utilisateur ou mot de passe incorrect.',
        ])->onlyInput('username');
    }

    /**
     * Déconnecte l'utilisateur
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
