<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;

class RiwayatApi extends BaseController
{
    protected $transaksiModel;
    protected $detailTransaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->detailTransaksiModel = new DetailTransaksiModel();
    }

    // GET api/riwayat-transaksi?search=...&date=YYYY-MM-DD&bulan=YYYY-MM
    public function index()
    {
        $user = $this->request->apiUser; // dari ApiAuthFilter

        $search = $this->request->getGet('search');
        $date   = $this->request->getGet('date');
        $bulan  = $this->request->getGet('bulan');

        if ($user['level'] === 'kasir') {
            // Kasir hanya boleh lihat transaksi miliknya sendiri
            $query = $this->transaksiModel->where('kode_kasir', $user['kode_login']);
        } else {
            // Admin lihat semua transaksi, sekalian join nama kasir yang memproses
            $query = $this->transaksiModel
                ->select('tbtransaksi.*, tblogin.nama_lengkap')
                ->join('tblogin', 'tblogin.kode_login = tbtransaksi.kode_kasir');
        }

        if (!empty($search)) {
            $query = $query->like('tbtransaksi.kode_transaksi', $search, 'both');
        }

        if (!empty($date)) {
            // Filter 1 hari spesifik (dipakai saat user pilih tanggal manual)
            $query = $query->where('DATE(tbtransaksi.created_at)', $date);
        } elseif (!empty($bulan)) {
            // Filter 1 bulan penuh (dipakai buat tampilan default "bulan ini"),
            // supaya database yang menyaring, bukan ambil semua lalu disaring di HP
            $query = $query->where("DATE_FORMAT(tbtransaksi.created_at, '%Y-%m')", $bulan);
        }

        $riwayat = $query->orderBy('tbtransaksi.created_at', 'DESC')->findAll();

        $riwayat = array_map(function ($item) {
            $item['total']      = (float) $item['total'];
            $item['bayar']      = (float) $item['bayar'];
            $item['kembalian']  = (float) $item['kembalian'];
            return $item;
        }, $riwayat);

        return $this->response->setJSON([
            'success' => true,
            'data'    => $riwayat
        ]);
    }

    // GET api/riwayat-transaksi/detail/{kode_transaksi}
    public function detail($kode_transaksi)
    {
        $user = $this->request->apiUser;

        $transaksi = $this->transaksiModel->getTransaksiWithKasirByKode($kode_transaksi);

        if (!$transaksi) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan'
            ]);
        }

        // Kasir tidak boleh intip detail transaksi milik kasir lain
        if ($user['level'] === 'kasir' && $transaksi['kode_kasir'] !== $user['kode_login']) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Anda tidak berhak melihat transaksi ini'
            ]);
        }

        $items = $this->detailTransaksiModel->getDetailByTransaksi($kode_transaksi);

        $transaksi['total']     = (float) $transaksi['total'];
        $transaksi['bayar']     = (float) $transaksi['bayar'];
        $transaksi['kembalian'] = (float) $transaksi['kembalian'];

        $items = array_map(function ($item) {
            $item['qty']      = (int) $item['qty'];
            $item['harga']    = (float) $item['harga'];
            $item['subtotal'] = (float) $item['subtotal'];
            return $item;
        }, $items);

        return $this->response->setJSON([
            'success' => true,
            'data'    => $transaksi,
            'items'   => $items
        ]);
    }
}
