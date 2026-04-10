<?php namespace App\Controllers;

class ProfileController extends BaseController
{
    public function show()
    {
        // Kunin ang naka‑login na user mula sa session
        $user = session('user');

        // Kung walang laman ang session, balik sa login
        if (!$user) {
            return redirect()->to('/login');
        }

        // Ipakita ang profile view
        return view('profile/show', ['user' => $user]);
    }


    public function edit() {
        $userId = session()->get('user')['id'];
        $user = $this->userModel->find($userId);
        return view('profile/edit', ['user' => $user]); // [cite: 84]
    }

    public function update() {
        $userId = session()->get('user')['id'];
        $user = $this->userModel->find($userId);

        // 1. Validation Rules [cite: 90, 91]
        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'phone' => 'permit_empty|numeric|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors()); // [cite: 92]
        }

        $updateData = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'student_id' => $this->request->getPost('student_id'),
            'course'     => $this->request->getPost('course'),
            'year_level' => $this->request->getPost('year_level'),
            'section'    => $this->request->getPost('section'),
            'phone'      => $this->request->getPost('phone'),
            'address'    => $this->request->getPost('address'),
        ];

        // 2. Handle Image Upload [cite: 93, 94]
        $file = $this->request->getFile('profile_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // I-validate ang image [cite: 96]
            $imgRules = ['profile_image' => 'is_image[profile_image]|mime_in[profile_image,image/jpg,image/jpeg,image/png,image/webp]|max_size[profile_image,2048]'];
            
            if ($this->validate($imgRules)) {
                // Burahin ang lumang picture kung meron [cite: 97]
                if (!empty($user['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_image'])) {
                    unlink(FCPATH . 'uploads/profiles/' . $user['profile_image']);
                }

                // Bagong filename [cite: 98]
                $newName = 'avatar_' . $userId . '_' . time() . '.' . $file->getExtension();
                $file->move(FCPATH . 'uploads/profiles/', $newName); // [cite: 99]
                $updateData['profile_image'] = $newName;
            }
        }

        $this->userModel->updateProfile($userId, $updateData); // [cite: 101]
        
        // I-update ang session para mag-reflect agad ang pangalan sa navbar [cite: 102]
        session()->set('user', array_merge(session()->get('user'), ['name' => $updateData['name']]));

        return redirect()->to('/profile')->with('success', 'Profile updated successfully!'); // [cite: 103]
    }
}