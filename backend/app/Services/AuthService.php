<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'customer',
        ]);

        return $this->issueToken($user);
    }

    public function login(string $email, string $password): array
    {
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return $this->issueToken($user);
    }

    public function issueToken(User $user, string $name = 'api'): array
    {
        $plainToken = Str::random(80);

        $user->tokens()->create([
            'name' => $name,
            'token' => hash('sha256', $plainToken),
        ]);

        return [
            'user' => $user,
            'token' => $plainToken,
        ];
    }
}
