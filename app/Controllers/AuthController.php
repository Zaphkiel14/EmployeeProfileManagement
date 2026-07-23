<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }


    public function auth()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validate the input
        if (empty($username) || empty($password)) {
            return redirect()->back()->withInput()->with('alerts', [
                [
                    'type' => 'danger',
                    'title' => 'Error!',
                    'message' => 'Username and password are required.',
                ],
            ]);
        }

        // Check the credentials against the database
        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('user_name', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('alerts', [
                [
                    'type' => 'danger',
                    'title' => 'Error!',
                    'message' => 'Invalid username or password.',
                ],
            ]);
        }

        // Set user session
        session()->set([
            'user_id' => $user['user_id'],
            'username' => $user['user_name'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to(route_to('dashboard'));
    }
}

