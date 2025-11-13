<?php
namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        $userModel = new UserModel();
        
        $data = [
            'user' => $userModel->find($userId)
        ];
        
        return view('profile/index', $data);
    }
    
    public function update()
    {
        $userId = session()->get('user_id');
        $userModel = new UserModel();
        
        if ($this->request->getMethod() === 'POST') {
            $validation = \Config\Services::validation();
            
            $validation->setRules([
                'name' => 'required|min_length[3]',
                'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
                'height' => 'permit_empty|decimal'
            ]);
            
            if ($validation->withRequest($this->request)->run()) {
                $data = [
                    'name' => $this->request->getPost('name'),
                    'email' => $this->request->getPost('email'),
                    'birth_date' => $this->request->getPost('birth_date'),
                    'gender' => $this->request->getPost('gender'),
                    'height' => $this->request->getPost('height'),
                    'target_weight' => $this->request->getPost('target_weight'),
                    'health_goals' => $this->request->getPost('health_goals')
                ];
                
                // Handle password change
                $password = $this->request->getPost('password');
                if (!empty($password)) {
                    $data['password'] = $password;
                }
                
                if ($userModel->update($userId, $data)) {
                    // Update session name if changed
                    if ($data['name'] !== session()->get('user_name')) {
                        session()->set('user_name', $data['name']);
                    }
                    
                    return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui!');
                } else {
                    return redirect()->back()->with('error', 'Gagal memperbarui profil!');
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
        }
        
        return redirect()->to('/profile');
    }
}