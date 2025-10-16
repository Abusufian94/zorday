<?php

namespace App\Repositories;

use App\Exceptions\ApiException;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    /**
     * Register a new user.
     *
     * @param array $data
     * @return array
     * @throws ApiException
     */
    public function register(array $data): array
    {


        try {
           
            $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => 2, //default 2  Assuming 'admin' => 1, 'user' => 2
        ]);

        $token = $user->createToken('API Token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
            
        } catch (\Exception $e) {
            throw new ApiException(
                message: 'Failed to create user.',
                error: 'user_creation_failed',
                code: 400,
                details: ['reason' => $e->getMessage()]
            );
        }

    }

    /**
     * Log in a user.
     *
     * @param array $credentials
     * @return array
     * @throws ApiException
     */
public function login(array $credentials): array
{
    // Attempt login
    if (!Auth::attempt($credentials)) {
        // Instead of throwing a custom exception, just throw a normal Exception
        throw new \Exception('Invalid credentials.');
    }

    $user = Auth::user();

    // Create token
    $token = $user->createToken('API Token')->plainTextToken;

    return ['user' => $user, 'token' => $token];
}





    /**
     * Log out a user.
     *
     * @param User $user
     * @return void
     */
    public function logout(User $user): void
    {
        $user->tokens()->delete();
    }
}