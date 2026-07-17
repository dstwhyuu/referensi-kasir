<?php
namespace App\Models;

use CodeIgniter\Model;

class KasirModel extends Model
{
    protected $table = 'tblogin';
    protected $primaryKey = 'kode_login';
    protected $allowedFields = ['username', 'password', 'nama_lengkap', 'level', 'shift'];
    protected $useTimestamps = true;

    public function getKasir()
    {
        return $this->where('level', 'kasir')->findAll();
    }
}