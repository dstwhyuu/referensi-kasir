<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;

class Laporan extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        
        $data = [
            'title' => 'Laporan Keuangan',
            'laporan_harian' => $this->transaksiModel->getLaporanHarian($tanggal),
            'total_penjualan' => $this->transaksiModel->getTotalPenjualanHarian($tanggal),
            'tanggal' => $tanggal
        ];
        return view('admin/laporan/index', $data);
    }
}