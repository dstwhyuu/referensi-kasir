<?php
namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'suppliers'; // Pastikan nama tabel benar
    protected $primaryKey = 'id_supplier';
    protected $allowedFields = [
        'kode_supplier', 'nama_supplier', 'nama_perusahaan', 'email', 'telepon',
        'alamat', 'kota', 'provinsi', 'kode_pos', 'nama_kontak', 'telepon_kontak',
        'website', 'kategori_supplier', 'status_supplier', 'terms_pembayaran',
        'limit_kredit', 'sisa_limit', 'rating_supplier', 'catatan',
        'tanggal_bergabung', 'created_by', 'updated_by'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Validation rules
    protected $validationRules = [
        'nama_supplier' => 'required|min_length[3]',
        'telepon' => 'required'
    ];
    
    protected $validationMessages = [
        'nama_supplier' => [
            'required' => 'Nama supplier harus diisi',
            'min_length' => 'Nama supplier minimal 3 karakter'
        ],
        'telepon' => [
            'required' => 'Telepon harus diisi'
        ]
    ];
    
    // Generate kode supplier otomatis
    public function generateKodeSupplier()
    {
        $prefix = 'SUP-';
        $date = date('ym');
        
        $last = $this->orderBy('id_supplier', 'DESC')->first();
        
        if ($last && !empty($last['kode_supplier'])) {
            $lastCode = $last['kode_supplier'];
            // Cari angka terakhir
            if (preg_match('/\d+$/', $lastCode, $matches)) {
                $lastNum = (int) $matches[0];
                $newNum = $lastNum + 1;
            } else {
                $newNum = 1;
            }
        } else {
            $newNum = 1;
        }
        
        return $prefix . $date . '-' . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }
    
    // Get active suppliers
    public function getActiveSuppliers()
    {
        return $this->where('status_supplier', 'aktif')->findAll();
    }
}