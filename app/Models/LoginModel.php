<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table = 'tblogin';
    protected $primaryKey = 'kode_login';
    protected $allowedFields = ['username', 'password', 'nama_lengkap', 'level', 'shift', 'created_at', 'api_token'];
    protected $useTimestamps = false;
    
    public function registerUser($data)
    {
        // Tambahkan created_at manual
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->insert($data);
    }

    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    public function checkShiftKasir($shift)
    {
        // Set timezone ke Bali
        date_default_timezone_set('Asia/Makassar');
        
        $currentHour = date('H');
        $currentTime = date('H:i');
        
        log_message('debug', "Shift check - Time: $currentTime, Hour: $currentHour, Shift: $shift");
        
        if ($shift == '1') {
            // Shift 1: 07.00 - 15.00
            $result = ($currentHour >= 7 && $currentHour < 15);
            log_message('debug', "Shift 1 validation: $result (07:00-15:00)");
            return $result;
        } elseif ($shift == '2') {
            // Shift 2: 18.00 - 06.00
            $result = ($currentHour >= 18 || $currentHour < 6);
            log_message('debug', "Shift 2 validation: $result (18:00-06:00)");
            return $result;
        }
        
        return false;
    }

    public function getKasirActiveShift()
    {
        date_default_timezone_set('Asia/Makassar');
        $currentHour = date('H');
        
        if ($currentHour >= 7 && $currentHour < 15) {
            return '1'; // Shift 1 aktif
        } elseif ($currentHour >= 15 && $currentHour < 23) {
            return '2'; // Shift 2 aktif
        } else {
            return '2'; // Shift 2 aktif (for hours outside 23-07)
        }
    }

    public function getAllKasir()
    {
        return $this->where('level', 'kasir')->findAll();
    }
}