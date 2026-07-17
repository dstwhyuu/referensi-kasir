<?php
namespace App\Models;

use CodeIgniter\Model;

class SupplierTransactionModel extends Model
{
    protected $table = 'supplier_transactions';
    protected $primaryKey = 'id_transaksi';
    protected $allowedFields = [
        'kode_transaksi', 'id_supplier', 'jenis_transaksi', 'tanggal_transaksi',
        'tanggal_jatuh_tempo', 'total_nominal', 'nominal_dibayar', 'status_transaksi',
        'metode_pembayaran', 'referensi_pembayaran', 'catatan', 'created_by'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Generate kode transaksi otomatis
    public function generateKodeTransaksi($jenis)
    {
        $prefix = '';
        switch($jenis) {
            case 'pembelian': $prefix = 'PO-'; break;
            case 'pembayaran': $prefix = 'PY-'; break;
            case 'retur': $prefix = 'RT-'; break;
            default: $prefix = 'TR-';
        }
        
        $date = date('ymd');
        $last = $this->where('jenis_transaksi', $jenis)
                    ->orderBy('kode_transaksi', 'DESC')
                    ->first();
        
        if ($last) {
            $lastCode = $last['kode_transaksi'];
            $lastNum = (int) substr($lastCode, -3);
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }
        
        return $prefix . $date . '-' . str_pad($newNum, 3, '0', STR_PAD_LEFT);
    }
}