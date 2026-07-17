<?php
namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;

class Transaksi extends BaseController
{
    protected $produkModel;
    protected $transaksiModel;
    protected $detailTransaksiModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->transaksiModel = new TransaksiModel();
        $this->detailTransaksiModel = new DetailTransaksiModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        
        if ($keyword) {
            $produk = $this->produkModel->searchProdukForKasir($keyword);
        } else {
            $produk = $this->produkModel->getProdukForKasir();
        }

        $data = [
            'title' => 'Transaksi Penjualan',
            'produk' => $produk,
            'keyword' => $keyword
        ];
        return view('kasir/transaksi/index', $data);
    }

    public function getProduk($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return $this->response->setJSON(['error' => 'Produk tidak ditemukan']);
        }
        
        // Cek apakah produk expired
        $isExpired = $this->checkProductExpired($produk);
        if ($isExpired) {
            return $this->response->setJSON([
                'error' => 'Produk expired',
                'message' => 'Produk "' . $produk['nama_produk'] . '" sudah expired sejak ' . date('d/m/Y', strtotime($produk['tanggal_exp']))
            ]);
        }
        
        return $this->response->setJSON($produk);
    }

    // TAMBAHKAN METHOD BARU UNTUK SCAN BARCODE
    public function scanBarcode()
    {
        $barcode = $this->request->getGet('barcode');
        
        if (!$barcode) {
            return $this->response->setJSON(['success' => false, 'message' => 'Barcode tidak ditemukan']);
        }

        $produk = $this->produkModel->getProdukByBarcode($barcode);
        
        if ($produk) {
            // Cek stok
            if ($produk['stok'] <= 0) {
                return $this->response->setJSON(['success' => false, 'message' => 'Stok produk habis']);
            }

            // CEK APAKAH PRODUK EXPIRED - TAMBAHKAN VALIDASI INI
            $isExpired = $this->checkProductExpired($produk);
            if ($isExpired) {
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => 'Produk "' . $produk['nama_produk'] . '" sudah expired sejak ' . date('d/m/Y', strtotime($produk['tanggal_exp']))
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'kode_produk' => $produk['kode_produk'],
                    'nama_produk' => $produk['nama_produk'],
                    'harga' => $produk['harga'],
                    'stok' => $produk['stok'],
                    'tanggal_exp' => $produk['tanggal_exp'],
                    'barcode' => $produk['barcode']
                ]
            ]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
    }

    // METHOD BARU UNTUK CEK PRODUK EXPIRED
    private function checkProductExpired($produk)
    {
        if (!empty($produk['tanggal_exp'])) {
            $today = date('Y-m-d');
            $expDate = $produk['tanggal_exp'];
            
            // Jika tanggal exp sudah lewat dari hari ini, return true
            return strtotime($expDate) < strtotime($today);
        }
        return false;
    }

    public function process()
    {
        // Ambil data sebagai JSON
        $json = $this->request->getJSON();
        
        if (!$json) {
            log_message('error', 'Data JSON tidak valid atau kosong');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data transaksi tidak valid'
            ]);
        }

        $cart = $json->cart ?? [];
        $total = $json->total ?? 0;
        $bayar = $json->bayar ?? 0;
        $kembalian = $json->kembalian ?? 0;

        // Log data yang diterima
        log_message('debug', 'Data diterima - Cart: ' . count($cart) . ' items, Total: ' . $total . ', Bayar: ' . $bayar);

        // Validasi data
        if (empty($cart)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Keranjang belanja kosong!'
            ]);
        }

        if ($total <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Total transaksi tidak valid!'
            ]);
        }

        if ($bayar < $total) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Jumlah bayar kurang dari total!'
            ]);
        }

        // VALIDASI PRODUK EXPIRED SEBELUM PROSES TRANSAKSI
        foreach ($cart as $item) {
            $product = $this->produkModel->find($item->kode_produk);
            if ($product) {
                $isExpired = $this->checkProductExpired($product);
                if ($isExpired) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Produk "' . $product['nama_produk'] . '" sudah expired sejak ' . date('d/m/Y', strtotime($product['tanggal_exp'])) . '. Transaksi tidak dapat diproses.'
                    ]);
                }
            }
        }

        // Generate kode transaksi
        $kode_transaksi = 'TRX-' . date('YmdHis');

        $dataTransaksi = [
            'kode_transaksi' => $kode_transaksi,
            'kode_kasir' => session()->get('kode_login'),
            'total' => $total,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
            'shift' => session()->get('shift')
        ];

        // Log data transaksi
        log_message('debug', 'Data transaksi: ' . print_r($dataTransaksi, true));

        // Start database transaction
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // METHOD 1: Coba dengan query builder langsung dulu
            $db->table('tbtransaksi')->insert($dataTransaksi);
            
            // Cek jika berhasil
            if ($db->affectedRows() === 0) {
                throw new \Exception('Gagal menyimpan transaksi utama - tidak ada baris yang terpengaruh');
            }

            log_message('debug', 'Transaksi utama berhasil disimpan: ' . $kode_transaksi);

            // Simpan detail transaksi
            foreach ($cart as $item) {
                // Convert object to array jika perlu
                $itemArray = is_object($item) ? (array)$item : $item;
                
                // Validasi item
                if (!isset($itemArray['kode_produk']) || !isset($itemArray['qty']) || !isset($itemArray['harga'])) {
                    throw new \Exception('Data item tidak lengkap');
                }

                $dataDetail = [
                    'kode_transaksi' => $kode_transaksi,
                    'kode_produk' => $itemArray['kode_produk'],
                    'qty' => $itemArray['qty'],
                    'harga' => $itemArray['harga'],
                    'subtotal' => $itemArray['subtotal'] ?? ($itemArray['harga'] * $itemArray['qty'])
                ];

                log_message('debug', 'Menyimpan detail: ' . print_r($dataDetail, true));

                // Simpan detail dengan query builder
                $db->table('tbdetail_transaksi')->insert($dataDetail);
                
                if ($db->affectedRows() === 0) {
                    throw new \Exception('Gagal menyimpan detail transaksi untuk produk: ' . $itemArray['kode_produk']);
                }

                // Update stok produk
                $produk = $this->produkModel->find($itemArray['kode_produk']);
                if (!$produk) {
                    throw new \Exception('Produk tidak ditemukan: ' . $itemArray['kode_produk']);
                }

                $stokBaru = $produk['stok'] - $itemArray['qty'];
                if ($stokBaru < 0) {
                    throw new \Exception('Stok produk ' . $produk['nama_produk'] . ' tidak mencukupi. Stok tersedia: ' . $produk['stok'] . ', Diminta: ' . $itemArray['qty']);
                }

                // Update stok dengan query builder
                $db->table('tbproduk')
                   ->where('kode_produk', $itemArray['kode_produk'])
                   ->update(['stok' => $stokBaru]);
                
                if ($db->affectedRows() === 0) {
                    throw new \Exception('Gagal update stok produk: ' . $itemArray['kode_produk']);
                }

                log_message('debug', 'Stok produk ' . $itemArray['kode_produk'] . ' berhasil diupdate dari ' . $produk['stok'] . ' menjadi ' . $stokBaru);
            }

            $db->transComplete();

            log_message('debug', 'Transaksi berhasil diselesaikan: ' . $kode_transaksi);

            return $this->response->setJSON([
                'success' => true,
                'kode_transaksi' => $kode_transaksi,
                'message' => 'Transaksi berhasil diproses'
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error dalam transaksi: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    // Alternative method jika masih error
    public function processAlternative()
    {
        // Ambil data sebagai JSON
        $input = file_get_contents('php://input');
        log_message('debug', 'Raw input: ' . $input);
        
        $json = json_decode($input);
        
        if (!$json) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data JSON tidak valid'
            ]);
        }

        $cart = $json->cart ?? [];
        $total = floatval($json->total ?? 0);
        $bayar = floatval($json->bayar ?? 0);
        $kembalian = floatval($json->kembalian ?? 0);

        // Validasi
        if (empty($cart)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Keranjang kosong'
            ]);
        }

        // VALIDASI PRODUK EXPIRED
        foreach ($cart as $item) {
            $product = $this->produkModel->find($item->kode_produk);
            if ($product && !empty($product['tanggal_exp'])) {
                $today = date('Y-m-d');
                if (strtotime($product['tanggal_exp']) < strtotime($today)) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Produk "' . $product['nama_produk'] . '" sudah expired. Transaksi tidak dapat diproses.'
                    ]);
                }
            }
        }

        // Generate kode transaksi
        $kode_transaksi = 'TRX-' . date('YmdHis');

        $db = \Config\Database::connect();
        
        try {
            // Insert transaksi
            $db->query("INSERT INTO tbtransaksi (kode_transaksi, kode_kasir, total, bayar, kembalian, shift) 
                       VALUES (?, ?, ?, ?, ?, ?)", [
                $kode_transaksi,
                session()->get('kode_login'),
                $total,
                $bayar,
                $kembalian,
                session()->get('shift')
            ]);

            // Insert detail
            foreach ($cart as $item) {
                $item = (array)$item;
                $db->query("INSERT INTO tbdetail_transaksi (kode_transaksi, kode_produk, qty, harga, subtotal) 
                           VALUES (?, ?, ?, ?, ?)", [
                    $kode_transaksi,
                    $item['kode_produk'],
                    $item['qty'],
                    $item['harga'],
                    $item['subtotal']
                ]);

                // Update stok
                $db->query("UPDATE tbproduk SET stok = stok - ? WHERE kode_produk = ?", [
                    $item['qty'],
                    $item['kode_produk']
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'kode_transaksi' => $kode_transaksi
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error sistem: ' . $e->getMessage()
            ]);
        }
    }

    // Method untuk debug database
    public function debugTables()
    {
        $db = \Config\Database::connect();
        
        try {
            // Cek tabel transaksi
            $transaksi = $db->query("SHOW TABLES LIKE 'tbtransaksi'")->getRow();
            $detail = $db->query("SHOW TABLES LIKE 'tbdetail_transaksi'")->getRow();
            
            $result = [
                'tbtransaksi_exists' => !empty($transaksi),
                'tbdetail_transaksi_exists' => !empty($detail)
            ];
            
            if ($transaksi) {
                $result['tbtransaksi_structure'] = $db->query("DESCRIBE tbtransaksi")->getResultArray();
            }
            
            if ($detail) {
                $result['tbdetail_transaksi_structure'] = $db->query("DESCRIBE tbdetail_transaksi")->getResultArray();
            }
            
            return $this->response->setJSON($result);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'error' => $e->getMessage()
            ]);
        }
    }
}