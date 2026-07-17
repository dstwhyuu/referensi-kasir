<?php
namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'tbproduk';
    protected $primaryKey = 'kode_produk';
    protected $allowedFields = ['kode_jenis', 'nama_produk', 'harga_beli', 'harga', 'stok', 'tanggal_exp', 'foto_produk', 'barcode'];
    protected $useTimestamps = true;

    public function getProdukWithJenis()
    {
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->findAll();
    }

    public function searchProduk($keyword)
    {
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->groupStart()
                    ->like('tbproduk.nama_produk', $keyword)
                    ->orLike('tbjenis_produk.nama_jenis', $keyword)
                    ->orLike('tbproduk.harga', $keyword)
                    ->orLike('tbproduk.harga_beli', $keyword)
                    ->orLike('tbproduk.stok', $keyword)
                    ->orLike('tbproduk.barcode', $keyword)
                    ->groupEnd()
                    ->findAll();
    }

    public function generateBarcode()
    {
        do {
            $barcode = '88' . str_pad(mt_rand(1, 9999999999), 10, '0', STR_PAD_LEFT);
            $existing = $this->where('barcode', $barcode)->first();
        } while ($existing);

        return $barcode;
    }

    public function getProdukByBarcode($barcode)
    {
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->where('tbproduk.barcode', $barcode)
                    ->first();
    }

    public function updateBarcodeForExistingProducts()
    {
        $products = $this->where('barcode IS NULL')->orWhere('barcode', '')->findAll();
        
        foreach ($products as $product) {
            $barcode = $this->generateBarcode();
            $this->update($product['kode_produk'], ['barcode' => $barcode]);
        }
        
        return count($products);
    }

    // UPDATE METHOD UNTUK KASIR - HAPUS FILTER STOK > 0
    public function getProdukForKasir()
    {
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->findAll();
    }

    public function searchProdukForKasir($keyword)
    {
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->groupStart()
                    ->like('tbproduk.nama_produk', $keyword)
                    ->orLike('tbproduk.barcode', $keyword)
                    ->orLike('tbproduk.kode_produk', $keyword)
                    ->groupEnd()
                    ->findAll();
    }

    // Method untuk mendapatkan produk yang mendekati tanggal exp
    public function getProdukMendekatiExp($days = 30)
    {
        $today = date('Y-m-d');
        $futureDate = date('Y-m-d', strtotime("+$days days"));
        
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->where('tbproduk.tanggal_exp >=', $today)
                    ->where('tbproduk.tanggal_exp <=', $futureDate)
                    ->where('tbproduk.stok >', 0)
                    ->findAll();
    }

    // ==================== TAMBAHAN UNTUK SUPPLIER ORDER ====================
    
    // Method untuk dropdown pesanan supplier
    public function getProductsForDropdown()
    {
        $products = $this->select('kode_produk, nama_produk, harga_beli, stok, barcode')
                        ->orderBy('nama_produk', 'ASC')
                        ->findAll();
        
        $data = [];
        foreach ($products as $product) {
            // Format: Nama Produk (Harga Beli: Rp X, Stok: Y)
            $data[$product['kode_produk']] = $product['nama_produk'] . 
                                             ' (Beli: Rp ' . number_format($product['harga_beli'], 0, ',', '.') . 
                                             ', Stok: ' . $product['stok'] . ')';
        }
        
        return $data;
    }

    // Method untuk update stok setelah penerimaan
    public function updateStockAfterReceipt($kodeProduk, $quantity)
    {
        $product = $this->find($kodeProduk);
        if ($product) {
            $newStock = $product['stok'] + $quantity;
            return $this->update($kodeProduk, ['stok' => $newStock]);
        }
        return false;
    }

    // ==================== METHOD BARU UNTUK DASHBOARD ====================
    
    public function getProdukTerlaris($limit = 5)
    {
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis, 
                            COALESCE(SUM(tbdetail_transaksi.qty), 0) as total_terjual,
                            COALESCE(SUM(tbdetail_transaksi.subtotal), 0) as total_penjualan')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->join('tbdetail_transaksi', 'tbdetail_transaksi.kode_produk = tbproduk.kode_produk', 'left')
                    ->groupBy('tbproduk.kode_produk')
                    ->orderBy('total_terjual', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function getStokHabis()
    {
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->where('tbproduk.stok', 0)
                    ->findAll();
    }

    public function getStokMenipis($threshold = 5)
    {
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->where('tbproduk.stok >', 0)
                    ->where('tbproduk.stok <=', $threshold)
                    ->findAll();
    }

    public function getProdukExpired()
    {
        $today = date('Y-m-d');
        return $this->select('tbproduk.*, tbjenis_produk.nama_jenis')
                    ->join('tbjenis_produk', 'tbjenis_produk.kode_jenis = tbproduk.kode_jenis')
                    ->where('tbproduk.tanggal_exp <', $today)
                    ->where('tbproduk.stok >', 0)
                    ->findAll();
    }

    // Method untuk mendapatkan riwayat stok produk
    public function getRiwayatStok($kode_produk)
    {
        $db = \Config\Database::connect();
        
        // Total terjual dari transaksi
        $totalTerjual = $db->table('tbdetail_transaksi')
                          ->selectSum('qty', 'total_terjual')
                          ->where('kode_produk', $kode_produk)
                          ->get()
                          ->getRowArray();
        
        // Produk saat ini
        $produk = $this->find($kode_produk);
        
        if (!$produk) {
            return null;
        }
        
        // Cari stok awal dari transaksi terakhir (ini adalah simulasi)
        // Dalam implementasi nyata, Anda perlu menyimpan stok_awal saat transaksi
        
        // Simulasi: stok_awal = stok_saat_ini + total_terjual
        $stok_terjual = $totalTerjual['total_terjual'] ?? 0;
        $stok_awal = $produk['stok'] + $stok_terjual;
        
        return [
            'produk' => $produk,
            'stok_saat_ini' => $produk['stok'],
            'stok_terjual' => $stok_terjual,
            'stok_awal' => $stok_awal
        ];
    }
} 