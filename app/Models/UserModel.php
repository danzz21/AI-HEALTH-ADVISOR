<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['email', 'password', 'name', 'birth_date', 'gender', 'height', 'initial_weight', 'target_weight', 'health_goals'];
    protected $useTimestamps = true;

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    public function calculateAge($birthDate)
    {
        if (!$birthDate) return 0;
        $birth = new \DateTime($birthDate);
        $today = new \DateTime();
        return $today->diff($birth)->y;
    }

    public function calculateBMI($weight, $height)
    {
        if ($height > 0 && $weight > 0) {
            $heightInMeter = $height / 100;
            return $weight / ($heightInMeter * $heightInMeter);
        }
        return 0;
    }

    public function getBMICategory($bmi)
    {
        if ($bmi < 18.5) return ['category' => 'Underweight', 'color' => 'yellow'];
        elseif ($bmi < 25) return ['category' => 'Normal', 'color' => 'green'];
        elseif ($bmi < 30) return ['category' => 'Overweight', 'color' => 'orange'];
        else return ['category' => 'Obese', 'color' => 'red'];
    }
}