<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectBasedOnRole();
        }
        return view('auth/login');
    }

    public function loginProcess()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->verifyLogin($email, $password);

        if ($user) {
            session()->set([
                'isLoggedIn' => true,
                'userId' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]);

            return $this->redirectBasedOnRole();
        }

        return redirect()->back()->with('error', 'Email atau password salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function unauthorized()
    {
        return view('errors/unauthorized');
    }

    private function redirectBasedOnRole()
    {
        $role = session()->get('role');
        
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'mechanic':
                return redirect()->to('/mechanic/jobs');
            case 'customer':
                return redirect()->to('/customer/book');
            default:
                return redirect()->to('/login');
        }
    }
}