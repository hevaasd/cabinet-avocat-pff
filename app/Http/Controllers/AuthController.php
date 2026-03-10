<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1- validation des données
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 2- vérifier credentials (des donnees)
    if (!Auth::attempt($request->only('email', 'password'))) 
    {
        return redirect()->back()->withErrors(['email' => 'Email ou mot de passe incorrect']);
    }

    // 3- connecter l'utilisateur
        $user = Auth::user();
        Auth::login($user);

    // 4- rediriger vers le dashboard
        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
    ]);
    }
    public function register(Request $request)
    {
    // 1- validation dyal data
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8|confirmed', // "password_confirmation"
    ]);

    // 2- créer user f database 
    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    // 3- connecter user li tsajlo
    Auth::login($user);

    // redirect l'utilisateur vers le dashboard après l'inscription
    return redirect('/dashboard');
}
}