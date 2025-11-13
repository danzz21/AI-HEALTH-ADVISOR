<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        if ($this->request->getMethod() === 'POST') {
            $validation = \Config\Services::validation();
            
            $validation->setRules([
                'name' => 'required|min_length[3]',
                'email' => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[6]',
                'password_confirm' => 'required|matches[password]'
            ]);
            
            if ($validation->withRequest($this->request)->run()) {
                $userModel = new UserModel();
                
                $userData = [
                    'name' => $this->request->getPost('name'),
                    'email' => $this->request->getPost('email'),
                    'password' => $this->request->getPost('password'),
                    'birth_date' => $this->request->getPost('birth_date'),
                    'gender' => $this->request->getPost('gender'),
                    'height' => $this->request->getPost('height'),
                    'initial_weight' => $this->request->getPost('initial_weight'),
                    'target_weight' => $this->request->getPost('target_weight'),
                    'health_goals' => $this->request->getPost('health_goals')
                ];
                
                if ($userModel->save($userData)) {
                    return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
                }
            }
            
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        return view('auth/register');
    }
    
    public function login()
    {
        if ($this->request->getMethod() === 'POST') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            
            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();
            
            if ($user && password_verify($password, $user['password'])) {
                $session = session();
                $session->set([
                    'user_id' => $user['id'],
                    'user_name' => $user['name'],
                    'user_email' => $user['email'],
                    'logged_in' => true
                ]);
                
                return redirect()->to('/dashboard');
            } else {
                return redirect()->back()->with('error', 'Email atau password salah!');
            }
        }
        
        return view('auth/login');
    }
    
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}