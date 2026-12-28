<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function registration(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'regex:/\A[^\x00]{1,72}\z/s', 'confirmed'],
        ]);
        $data['role_id'] = Role::where('slug', Role::READER)->firstOrFail()->id;
        $user = User::create($data);

        return response()->json(['user' => $user], 201);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'regex:/\A[^\x00]{1,72}\z/s'],
        ]);

        if (! Auth::once($credentials)) {
            return response()->json(['message' => 'Неверный email или пароль.'], 401);
        }

        return response()->json([
            'token' => Auth::user()->createToken('api')->plainTextToken,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
