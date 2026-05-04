<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            $token = $user->createToken('vendor_token')->plainTextToken;
            return response()->json(['status' => 'success', 'token' => $token, 'message' => 'Login berhasil']);
        }

        return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
    }
}