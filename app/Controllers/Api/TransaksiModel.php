<?php
namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'tbtransaksi';
    protected $primaryKey = 'kode_transaksi';
    protected $allowedFields = ['kode_transaksi', 'kode_kasir', 'total', 'bayar', 'kembalian', 'shift', 'metode_pembayaran'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getTransaksiWithKasir()
    {
        return $this->select('tbtransaksi.*, tblogin.nama_lengkap')
                    ->join('tblogin', 'tblogin.kode_login = tbtransaksi.kode_kasir')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Tambahkan method ini untuk detail transaksi
    public function getTransaksiWithKasirByKode($kode_transaksi)
    {
        return $this->select('tbtransaksi.*, tblogin.nama_lengkap')
                    ->join('tblogin', 'tblogin.kode_login = tbtransaksi.kode_kasir')
                    ->where('tbtransaksi.kode_transaksi', $kode_transaksi)
                    ->first();
    }

    public function getLaporanHarian($tanggal = null)
    {
        if (!$tanggal) {
            $tanggal = date('Y-m-d');
        }

        return $this->select('shift, COUNT(*) as total_transaksi, SUM(total) as total_penjualan')
                    ->where('DATE(created_at)', $tanggal)
                    ->groupBy('shift')
                    ->findAll();
    }

    public function getTotalPenjualanHarian($tanggal = null)
    {
        if (!$tanggal) {
            $tanggal = date('Y-m-d');
        }

        $result = $this->select('SUM(total) as total')
                      ->where('DATE(created_at)', $tanggal)
                      ->first();

        return $result ? $result['total'] : 0;
    }
}