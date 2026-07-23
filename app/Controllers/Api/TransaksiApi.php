<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProdukModel;

class TransaksiApi extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }
public function store()
{
    $user = $this->request->apiUser; // dari ApiAuthFilter

    // Tentukan nilai shift yang akan disimpan ke transaksi:
    // - Kasir: pakai shift asli miliknya (1 atau 2)
    // - Admin: pakai label "ADMIN" (supaya tidak melanggar constraint NOT NULL di database)
    $shiftUntukTransaksi = ($user['level'] === 'kasir') ? $user['shift'] : 'ADMIN';

    $json = $this->request->getJSON();
    $cart      = $json->cart ?? [];
    $total     = $json->total ?? 0;
    $bayar     = $json->bayar ?? 0;
    $kembalian = $json->kembalian ?? 0;
    $metodePembayaran = $json->metode_pembayaran ?? 'tunai';

    if (!in_array($metodePembayaran, ['tunai', 'qris'])) {
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => 'Metode pembayaran tidak valid'
        ]);
    }

    if (empty($cart)) {
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => 'Keranjang belanja kosong'
        ]);
    }

    if ($bayar < $total) {
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => 'Jumlah bayar kurang dari total'
        ]);
    }

    foreach ($cart as $item) {
        $produk = $this->produkModel->find($item->kode_produk);
        if (!$produk) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => "Produk dengan kode {$item->kode_produk} tidak ditemukan"
            ]);
        }
        if ($produk['stok'] < $item->qty) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => "Stok {$produk['nama_produk']} tidak mencukupi. Sisa: {$produk['stok']}"
            ]);
        }
    }

    $kodeTransaksi = 'TRX-' . date('YmdHis');

    $db = \Config\Database::connect();
    $db->transStart();

    try {  
        $db->table('tbtransaksi')->insert([
            'kode_transaksi'     => $kodeTransaksi,
            'kode_kasir'         => $user['kode_login'],
            'total'              => $total,
            'bayar'              => $bayar,
            'kembalian'          => $kembalian,
            'shift'              => $shiftUntukTransaksi,
            'metode_pembayaran'  => $metodePembayaran,
        ]);

        foreach ($cart as $item) {
            $db->table('tbdetail_transaksi')->insert([
                'kode_transaksi' => $kodeTransaksi,
                'kode_produk'    => $item->kode_produk,
                'qty'            => $item->qty,
                'harga'          => $item->harga,
                'subtotal'       => $item->harga * $item->qty,
            ]);

            $produk = $this->produkModel->find($item->kode_produk);
            $db->table('tbproduk')
               ->where('kode_produk', $item->kode_produk)
               ->update(['stok' => $produk['stok'] - $item->qty]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception('Gagal menyimpan transaksi ke database');
        }

        return $this->response->setJSON([
            'success'        => true,
            'message'        => 'Transaksi berhasil disimpan',
            'kode_transaksi' => $kodeTransaksi
        ]);

    } catch (\Throwable $e) {
        $db->transRollback();
        log_message('error', 'TransaksiApi error: ' . $e->getMessage());

        return $this->response->setStatusCode(500)->setJSON([
            'success' => false,
            'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
        ]);
    }
}
}