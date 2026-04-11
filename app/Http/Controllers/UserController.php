<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getAllUsers()
    {
        return response() ->json([
            'users' => [
                [
                    'id' => 1,
                    'name' => 'John Doe',
                    'email' => 'test@gmail.com',
                    'role' => 'admin',
                ],
                [
                    'id' => 1,
                    'name' => 'Janith Sandaruwan',
                    'email' => 'Janith@gmail.com',
                    'role' => 'admin',
                ],
                [
                    'id' => 1,
                    'name' => 'Nuwan Gamlath',
                    'email' => 'nuwan@gmail.com',
                    'role' => 'admin',
                ]
            ]
        ]);
    }
}
