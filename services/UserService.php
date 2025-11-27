<?php

namespace app\services;

use app\models\User;

class UserService
{
    public function login($username, $password)
    {
        $user = User::findByUsername($username);
        if ($user && $user->validatePassword($password)) {
            return [
                'success' => true,
                'token' => $user->generateAccessToken(),
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                ]
            ];
        }
        return ['success' => false, 'message' => 'Invalid username or password'];
    }

    public function register($username, $password)
    {
        if (User::findByUsername($username)) {
            return ['success' => false, 'message' => 'Username already exists'];
        }

        $user = new User();
        $user->username = $username;
        $user->setPassword($password);

        if ($user->save()) {
            return [
                'success' => true,
                'token' => $user->generateAccessToken(),
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                ]
            ];
        }
        return ['success' => false, 'message' => 'Registration failed', 'errors' => $user->errors];
    }
}
