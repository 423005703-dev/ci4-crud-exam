<?php

namespace App\Controllers;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function save()
    {
        $userModel = new UserModel();

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'student_id' => $this->request->getPost('student_id'),
            'student_name' => $this->request->getPost('student_name'),
            'course' => $this->request->getPost('course'),
            'year_level' => $this->request->getPost('year_level'),
            'section' => $this->request->getPost('section'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'profile_image' => $this->request->getPost('profile_image')
        ];

        $userModel->save($data);

        return redirect()->to('/users')->with('success', 'Student profile saved successfully!');
    }
}