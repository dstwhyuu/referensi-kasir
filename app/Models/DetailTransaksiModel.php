<?php
namespace App\Models;

use CodeIgniter\Model;

class DetailTransaksiModel extends Model
{
    protected $table = 'tbdetail_transaksi';
    protected $primaryKey = 'kode_detail';
    protected $allowedFields = ['kode_transaksi', 'kode_produk', 'qty', 'harga', 'subtotal'];
    protected $useTimestamps = false;
    
    public function getDetailByTransaksi($kode_transaksi)
    {
        return $this->select('tbdetail_transaksi.*, tbproduk.nama_produk')
                    ->join('tbproduk', 'tbproduk.kode_produk = tbdetail_transaksi.kode_produk')
                    ->where('tbdetail_transaksi.kode_transaksi', $kode_transaksi)
                    ->findAll();
    }
}