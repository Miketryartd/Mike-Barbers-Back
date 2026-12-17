<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    //
    public function register(RegisterRequest $request): UserResource{
        $data = $request->validated();
        $user = User::create($data);
        return new UserResource($user);
    }

    public function login(LoginRequest $request): UserResource{
        $data = $request->validated();
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)){
            throw ValidationException::withMessages([
                'email' => ['Incorrect credentials.']
            ]);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return ((new UserResource($user))->additional(['meta' => ['token' => $token]]));
    }

    public function logout(Request $request): Response{
           $request->user()->currentAccessToken()->delete();
           return response()->noContent();
    }
}
