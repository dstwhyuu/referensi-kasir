<?php
namespace App\Models;

use CodeIgniter\Model;

class JenisProdukModel extends Model
{
    protected $table = 'tbjenis_produk';
    protected $primaryKey = 'kode_jenis';
    protected $allowedFields = ['nama_jenis'];
    protected $useTimestamps = true;
}