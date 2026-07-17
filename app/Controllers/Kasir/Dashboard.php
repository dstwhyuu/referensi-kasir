<?php
namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;

class Dashboard extends BaseController
{
    protected $transaksiModel;
    protected $detailTransaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->detailTransaksiModel = new DetailTransaksiModel();
    }

    public function index()
    {
        // Ambil kode kasir dari session
        $kasirCode = session()->get('kode_login');
        $today = date('Y-m-d');

        // Hitung jumlah transaksi hari ini
        $totalTransaksi = $this->transaksiModel
            ->where('kode_kasir', $kasirCode)
            ->where('DATE(created_at)', $today)
            ->countAllResults();

        // Hitung total penjualan hari ini
        $totalPenjualanResult = $this->transaksiModel
            ->selectSum('total')
            ->where('kode_kasir', $kasirCode)
            ->where('DATE(created_at)', $today)
            ->get()
            ->getRow();

        $totalPenjualan = $totalPenjualanResult ? $totalPenjualanResult->total : 0;

        // Hitung total produk terjual hari ini
        $produkTerjualResult = $this->detailTransaksiModel
            ->selectSum('qty')
            ->join('tbtransaksi', 'tbtransaksi.kode_transaksi = tbdetail_transaksi.kode_transaksi')
            ->where('tbtransaksi.kode_kasir', $kasirCode)
            ->where('DATE(tbtransaksi.created_at)', $today)
            ->get()
            ->getRow();

        $produkTerjual = $produkTerjualResult ? $produkTerjualResult->qty : 0;

        $data = [
            'title' => 'Dashboard Kasir',
            'totalTransaksi' => $totalTransaksi,
            'totalPenjualan' => $totalPenjualan,
            'produkTerjual' => $produkTerjual
        ];

        return view('kasir/dashboard/index', $data);
    }
}
