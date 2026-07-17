<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\KasirModel;
use App\Models\ProdukModel;

class Dashboard extends BaseController
{
    protected $transaksiModel;
    protected $kasirModel;
    protected $produkModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->kasirModel = new KasirModel();
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        // Data statistik baru
        $produkTerlaris = $this->produkModel->getProdukTerlaris(5);
        $stokHabis = $this->produkModel->getStokHabis();
        $stokMenipis = $this->produkModel->getStokMenipis();
        $produkExpired = $this->produkModel->getProdukExpired();
        
        $data = [
            'title' => 'Dashboard Admin',
            'total_kasir' => $this->kasirModel->where('level', 'kasir')->countAllResults(),
            'total_produk' => $this->produkModel->countAll(),
            'total_penjualan_hari_ini' => $this->transaksiModel->getTotalPenjualanHarian(),
            'laporan_harian' => $this->transaksiModel->getLaporanHarian(),
            'transaksi_terbaru' => $this->transaksiModel->getTransaksiWithKasir(),
            // Data baru untuk dashboard
            'produk_terlaris' => $produkTerlaris,
            'stok_habis_count' => count($stokHabis),
            'stok_habis_list' => $stokHabis,
            'stok_menipis_count' => count($stokMenipis),
            'stok_menipis_list' => $stokMenipis,
            'produk_expired_count' => count($produkExpired),
            'produk_expired_list' => $produkExpired
        ];
        return view('admin/dashboard/index', $data);
    }
}