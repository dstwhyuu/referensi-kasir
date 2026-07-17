<?php
namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;

class RiwayatTransaksi extends BaseController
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
        $kode_kasir = session()->get('kode_login');

        // Get search and filter parameters
        $search = $this->request->getGet('search');
        $date = $this->request->getGet('date');

        // Start building the query
        $query = $this->transaksiModel->where('kode_kasir', $kode_kasir);

        // Apply search filter (by transaction code)
        if (!empty($search)) {
            $query = $query->like('kode_transaksi', $search, 'both');
        }

        // Apply date filter
        if (!empty($date)) {
            $query = $query->where('DATE(created_at)', $date);
        }

        $data = [
            'title' => 'Riwayat Transaksi',
            'transaksi' => $query->orderBy('created_at', 'DESC')->findAll()
        ];
        return view('kasir/riwayat_transaksi/index', $data);
    }

    public function detail($kode_transaksi)
    {
        $data = [
            'title' => 'Detail Transaksi',
            'transaksi' => $this->transaksiModel->find($kode_transaksi),
            'detail_transaksi' => $this->detailTransaksiModel->getDetailByTransaksi($kode_transaksi)
        ];
        return view('kasir/riwayat_transaksi/detail', $data);
    }

    public function printNota($kode_transaksi)
    {
        $data = [
            'transaksi' => $this->transaksiModel->find($kode_transaksi),
            'detail_transaksi' => $this->detailTransaksiModel->getDetailByTransaksi($kode_transaksi)
        ];
        return view('kasir/riwayat_transaksi/print_nota', $data);
    }
}