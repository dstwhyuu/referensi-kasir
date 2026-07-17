<?php
namespace App\Controllers\Admin;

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
        // Get search and filter parameters
        $search = $this->request->getGet('search');
        $date = $this->request->getGet('date');

        // Start building the query
        $query = $this->transaksiModel->select('tbtransaksi.*, tblogin.nama_lengkap')
                                      ->join('tblogin', 'tblogin.kode_login = tbtransaksi.kode_kasir');

        // Apply search filter (by transaction code)
        if (!empty($search)) {
            $query = $query->like('tbtransaksi.kode_transaksi', $search, 'both');
        }

        // Apply date filter
        if (!empty($date)) {
            $query = $query->where('DATE(tbtransaksi.created_at)', $date);
        }

        $data = [
            'title' => 'Riwayat Transaksi',
            'transaksi' => $query->orderBy('tbtransaksi.created_at', 'DESC')->findAll()
        ];
        return view('admin/riwayat_transaksi/index', $data);
    }

    public function detail($kode_transaksi)
    {
        $data = [
            'title' => 'Detail Transaksi',
            'transaksi' => $this->transaksiModel->getTransaksiWithKasirByKode($kode_transaksi),
            'detail_transaksi' => $this->detailTransaksiModel->getDetailByTransaksi($kode_transaksi)
        ];
        return view('admin/riwayat_transaksi/detail', $data);
    }

    public function printNota($kode_transaksi)
    {
        $data = [
            'transaksi' => $this->transaksiModel->getTransaksiWithKasirByKode($kode_transaksi),
            'detail_transaksi' => $this->detailTransaksiModel->getDetailByTransaksi($kode_transaksi)
        ];
        return view('admin/riwayat_transaksi/print_nota', $data);
    }
}
