<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // POST /api/login
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'email'       => ['required','email'],
            'password'    => ['required','string'],
            'device_name' => ['nullable','string','max:255'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $device = $data['device_name'] ?? 'postman';
        $token = $user->createToken($device)->plainTextToken;

        return response()->json([
            'message'    => 'Login correcto',
            'token'      => $token,
            'token_type' => 'Bearer',
        ]);
    }
}