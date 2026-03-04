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
    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json([
            'message' => 'Email ou mot de passe incorrect'
        ], 401);
    }

    // 3- récupérer user dyalna li kayn f database
    $user = Auth::user();

    // 4- créer token bach n9adro nst3mlo f les requetes li jaya
    $token = $user->createToken('auth_token')->plainTextToken;

    // 5- réponse dyal login
    return response()->json([
        'message' => 'Login successful',
        'access_token' => $token,
        'token_type' => 'Bearer',
    ]);
    }
}