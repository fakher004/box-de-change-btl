<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Affiche le formulaire d'ajout utilisateur (optionnel)
    public function create()
    {
        return view('admin.create_user'); // ta vue formulaire
    }

    public function index()
{
    $users = User::all();
    return view('admin.dashboard', compact('users'));
}

// Supprimer un utilisateur
public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('admin.dashboard')->with('success', 'Utilisateur supprimé avec succès.');
}

    // Traite la soumission du formulaire et crée l'utilisateur
    public function store(Request $request)

    {
         // Affiche tout ce qui est envoyé


        $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ]);
        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);
        
    
        return redirect()->route('admin.users.create')->with('success', 'Utilisateur créé avec succès !');
    }
    
}
