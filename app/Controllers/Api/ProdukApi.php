<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProdukModel;

class ProdukApi extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }

  public function index()
{
    $keyword = $this->request->getGet('keyword');

    $produk = $keyword
        ? $this->produkModel->searchProdukForKasir($keyword)
        : $this->produkModel->getProdukForKasir();

    $host   = $this->request->getServer('HTTP_HOST');
    $scheme = (!empty($this->request->getServer('HTTPS')) && $this->request->getServer('HTTPS') !== 'off') ? 'https' : 'http';
    $dynamicBaseUrl = $scheme . '://' . $host . '/casirku/';

    $produk = array_map(function ($item) use ($dynamicBaseUrl) {
        $item['kode_produk'] = (int) $item['kode_produk'];
        $item['kode_jenis']  = (int) $item['kode_jenis'];
        $item['harga']       = (float) $item['harga'];
        $item['harga_beli']  = (float) $item['harga_beli'];
        $item['stok']        = (int) $item['stok'];

        if (!empty($item['foto_produk']) && file_exists('uploads/produk/' . $item['foto_produk'])) {
            $item['foto_url'] = $dynamicBaseUrl . 'uploads/produk/' . $item['foto_produk'];
        } else {
            $item['foto_url'] = null;
        }

        return $item;
    }, $produk);

    return $this->response->setJSON([
        'success' => true,
        'data'    => $produk
    ]);
}
}