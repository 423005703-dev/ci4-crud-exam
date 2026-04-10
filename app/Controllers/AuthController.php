<?php namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    // Show register form
    public function register()
    {
        return view('auth/register');
    }

    // Handle register POST
    public function attemptRegister()
    {
        $userModel = new UserModel();
        $userModel->save([
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // ✅ Pagkatapos mag-register, redirect sa login page
        return redirect()->to('/login')->with('success', 'Registration successful! Please login.');
    }

    // Show login form
    public function login()
    {
        return view('auth/login');
    }

    // Handle login POST
    public function attemptLogin()
    {
        $userModel = new UserModel();
        $user = $userModel->where('email', $this->request->getPost('email'))->first();

        if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
            // ✅ Save buong user record sa session
            session()->set('user', $user);

            // Pagkatapos mag-login, redirect sa profile page
            return redirect()->to('/profile');
        }

        return redirect()->back()->with('error', 'Invalid email or password.');
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
