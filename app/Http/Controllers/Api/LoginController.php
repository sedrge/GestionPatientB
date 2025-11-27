<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = $this->authService->login($request->email, $request->password);

        if (!$user) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }

        return response()->json(['message' => 'Connexion réussie', 'user' => $user]);
    }
}
