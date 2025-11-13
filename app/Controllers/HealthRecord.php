<?php
namespace App\Controllers;

use App\Models\HealthRecordModel;

class HealthRecord extends BaseController
{
    public function create()
    {
        if ($this->request->getMethod() === 'POST') {
            $validation = \Config\Services::validation();
            
            $validation->setRules([
                'date' => 'required|valid_date',
                'weight' => 'permit_empty|decimal',
                'blood_pressure_systolic' => 'permit_empty|integer',
                'sleep_hours' => 'permit_empty|decimal'
            ]);
            
            if ($validation->withRequest($this->request)->run()) {
                $healthModel = new HealthRecordModel();
                
                $data = [
                    'user_id' => session()->get('user_id'),
                    'date' => $this->request->getPost('date'),
                    'weight' => $this->request->getPost('weight'),
                    'blood_pressure_systolic' => $this->request->getPost('blood_pressure_systolic'),
                    'blood_pressure_diastolic' => $this->request->getPost('blood_pressure_diastolic'),
                    'heart_rate' => $this->request->getPost('heart_rate'),
                    'sleep_hours' => $this->request->getPost('sleep_hours'),
                    'sleep_quality' => $this->request->getPost('sleep_quality'),
                    'activity_minutes' => $this->request->getPost('activity_minutes'),
                    'mood' => $this->request->getPost('mood'),
                    'food_intake' => $this->request->getPost('food_intake'),
                    'water_intake' => $this->request->getPost('water_intake'),
                    'steps_count' => $this->request->getPost('steps_count'),
                    'notes' => $this->request->getPost('notes')
                ];
                
                if ($healthModel->save($data)) {
                    return redirect()->to('/dashboard')->with('success', 'Data kesehatan berhasil disimpan!');
                } else {
                    return redirect()->back()->with('error', 'Gagal menyimpan data kesehatan!');
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
        }
        
        return view('health/create');
    }
    
    public function history()
    {
        $userId = session()->get('user_id');
        $healthModel = new HealthRecordModel();
        
        $data = [
            'records' => $healthModel->where('user_id', $userId)
                                   ->orderBy('date', 'DESC')
                                   ->findAll(50)
        ];
        
        return view('health/history', $data);
    }
}