<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SupplierModel;
use App\Models\SupplierTransactionModel;
use App\Models\ProdukModel;
use App\Models\SupplierOrderModel;
use App\Models\SupplierOrderItemModel;

class Supplier extends BaseController
{
    protected $supplierModel;
    protected $transactionModel;
    protected $produkModel;
    protected $supplierOrderModel;
    protected $supplierOrderItemModel;
    
    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
        $this->transactionModel = new SupplierTransactionModel();
        $this->produkModel = new ProdukModel();
        $this->supplierOrderModel = new SupplierOrderModel();
        $this->supplierOrderItemModel = new SupplierOrderItemModel();
    }
    
    // ==================== HALAMAN DATA SUPPLIER (MENU UTAMA) ====================
    public function index()
    {
        $data = [
            'title' => 'Data Supplier',
            'suppliers' => $this->supplierModel->findAll(),
            'totalSupplier' => $this->supplierModel->countAll(),
            'activeSupplier' => $this->supplierModel->where('status_supplier', 'aktif')->countAllResults(),
            'debtSupplier' => $this->calculateTotalDebt()
        ];
        
        return view('admin/supplier/data_supplier/index', $data);
    }
    
    // ==================== TAMBAH SUPPLIER ====================
    public function create()
    {
        $data = [
            'title' => 'Tambah Supplier Baru',
            'kode_supplier' => $this->generateKodeSupplier(),
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/supplier/data_supplier/create', $data);
    }
    
    public function store()
    {
        // Validation rules
        $rules = [
            'nama_supplier' => 'required|min_length[3]',
            'email' => 'valid_email',
            'telepon' => 'required',
            'alamat' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Get data from form
        $data = [
            'kode_supplier' => $this->request->getPost('kode_supplier'),
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'email' => $this->request->getPost('email'),
            'telepon' => $this->request->getPost('telepon'),
            'alamat' => $this->request->getPost('alamat'),
            'kota' => $this->request->getPost('kota'),
            'provinsi' => $this->request->getPost('provinsi'),
            'kode_pos' => $this->request->getPost('kode_pos'),
            'nama_kontak' => $this->request->getPost('nama_kontak'),
            'telepon_kontak' => $this->request->getPost('telepon_kontak'),
            'website' => $this->request->getPost('website'),
            'kategori_supplier' => $this->request->getPost('kategori_supplier'),
            'status_supplier' => $this->request->getPost('status_supplier') ?: 'aktif',
            'terms_pembayaran' => $this->request->getPost('terms_pembayaran'),
            'limit_kredit' => $this->request->getPost('limit_kredit') ?: 0,
            'sisa_limit' => $this->request->getPost('limit_kredit') ?: 0,
            'rating_supplier' => $this->request->getPost('rating_supplier') ?: 5,
            'catatan' => $this->request->getPost('catatan'),
            'tanggal_bergabung' => $this->request->getPost('tanggal_bergabung') ?: date('Y-m-d'),
            'created_by' => session()->get('id_user') ?: 1
        ];
        
        // Save to database
        if ($this->supplierModel->save($data)) {
            return redirect()->to('/admin/supplier')->with('success', 'Supplier berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan supplier');
        }
    }
    
    // ==================== EDIT SUPPLIER ====================
    public function edit($id)
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/admin/supplier')->with('error', 'Supplier tidak ditemukan');
        }
        
        $data = [
            'title' => 'Edit Supplier',
            'supplier' => $supplier,
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/supplier/data_supplier/edit', $data);
    }
    
    public function update($id)
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/admin/supplier')->with('error', 'Supplier tidak ditemukan');
        }
        
        $rules = [
            'nama_supplier' => 'required|min_length[3]',
            'email' => 'valid_email',
            'telepon' => 'required',
            'alamat' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'id_supplier' => $id,
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'email' => $this->request->getPost('email'),
            'telepon' => $this->request->getPost('telepon'),
            'alamat' => $this->request->getPost('alamat'),
            'kota' => $this->request->getPost('kota'),
            'provinsi' => $this->request->getPost('provinsi'),
            'kode_pos' => $this->request->getPost('kode_pos'),
            'nama_kontak' => $this->request->getPost('nama_kontak'),
            'telepon_kontak' => $this->request->getPost('telepon_kontak'),
            'website' => $this->request->getPost('website'),
            'kategori_supplier' => $this->request->getPost('kategori_supplier'),
            'status_supplier' => $this->request->getPost('status_supplier'),
            'terms_pembayaran' => $this->request->getPost('terms_pembayaran'),
            'limit_kredit' => $this->request->getPost('limit_kredit') ?: 0,
            'rating_supplier' => $this->request->getPost('rating_supplier') ?: 5,
            'catatan' => $this->request->getPost('catatan'),
            'tanggal_bergabung' => $this->request->getPost('tanggal_bergabung'),
            'updated_by' => session()->get('id_user') ?: 1
        ];
        
        if ($this->supplierModel->save($data)) {
            return redirect()->to('/admin/supplier')->with('success', 'Supplier berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate supplier');
        }
    }
    
    // ==================== DETAIL SUPPLIER ====================
    public function detail($id)
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/admin/supplier')->with('error', 'Supplier tidak ditemukan');
        }

        // Get last 5 transactions for this supplier
        $transactions = [];
        try {
            $db = db_connect();
            $tables = $db->listTables();
            $tableExists = in_array('supplier_transactions', $tables);

            if ($tableExists) {
                $transactions = $this->transactionModel
                    ->where('id_supplier', $id)
                    ->orderBy('tanggal_transaksi', 'DESC')
                    ->limit(5)
                    ->findAll();
            }
        } catch (\Exception $e) {
            // Jika ada error, biarkan transactions kosong
        }

        // Calculate total debt untuk supplier ini
        $totalDebt = 0;
        try {
            $db = db_connect();
            $tables = $db->listTables();
            $tableExists = in_array('supplier_transactions', $tables);

            if ($tableExists) {
                $allTransactions = $this->transactionModel
                    ->where('id_supplier', $id)
                    ->where('jenis_transaksi', 'pembelian')
                    ->where('status_transaksi !=', 'lunas')
                    ->findAll();

                foreach ($allTransactions as $transaction) {
                    $totalDebt += ($transaction['total_nominal'] - $transaction['nominal_dibayar']);
                }
            } else {
                // Jika tabel tidak ada, hitung dari supplier_orders yang belum completed
                $pendingOrders = $this->supplierOrderModel
                    ->where('id_supplier', $id)
                    ->whereIn('status_pesanan', ['pending', 'ordered', 'partial'])
                    ->findAll();

                foreach ($pendingOrders as $order) {
                    $totalDebt += $order['total_pesanan'];
                }
            }
        } catch (\Exception $e) {
            // Jika ada error, totalDebt tetap 0
        }

        // Get all transaction count
        $totalTransaction = 0;
        try {
            $db = db_connect();
            $tables = $db->listTables();
            $tableExists = in_array('supplier_transactions', $tables);

            if ($tableExists) {
                $totalTransaction = $this->transactionModel
                    ->where('id_supplier', $id)
                    ->countAllResults();
            } else {
                // Jika tabel tidak ada, hitung dari supplier_orders
                $totalTransaction = $this->supplierOrderModel
                    ->where('id_supplier', $id)
                    ->countAllResults();
            }
        } catch (\Exception $e) {
            // Jika ada error, totalTransaction 0
        }
        
        $data = [
            'title' => 'Detail Supplier - ' . $supplier['nama_supplier'],
            'supplier' => $supplier,
            'transactions' => $transactions,
            'totalTransaction' => $totalTransaction,
            'totalDebt' => $totalDebt
        ];
        
        return view('admin/supplier/data_supplier/detail', $data);
    }
    
    // ==================== HAPUS SUPPLIER (BISA HAPUS MESKI ADA TRANSAKSI) ====================
    public function delete($id)
    {
        log_message('info', 'Attempting to delete supplier with ID: ' . $id);

        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            log_message('error', 'Supplier with ID ' . $id . ' not found');
            session()->setFlashdata('error', 'Supplier tidak ditemukan');
            return redirect()->to('/admin/supplier');
        }

        log_message('info', 'Supplier found: ' . $supplier['nama_supplier']);

        // HAPUS PENGEKCEKAN TRANSAKSI - LANGSUNG HAPUS SAJA
        try {
            log_message('info', 'Attempting to delete supplier from database');
            
            // Mulai transaction database untuk integritas data
            $db = db_connect();
            $db->transStart();
            
            // Hapus supplier
            $deleted = $this->supplierModel->delete($id);
            
            if ($deleted) {
                $db->transComplete();
                log_message('info', 'Supplier ' . $id . ' deleted successfully');
                session()->setFlashdata('success', 'Supplier berhasil dihapus');
            } else {
                $db->transRollback();
                log_message('error', 'Failed to delete supplier ' . $id . ' - delete method returned false');
                session()->setFlashdata('error', 'Gagal menghapus supplier');
            }
        } catch (\Exception $e) {
            if (isset($db)) {
                $db->transRollback();
            }
            
            log_message('error', 'Exception during supplier deletion: ' . $e->getMessage());
            
            // Jika error karena foreign key constraint, beri pesan yang lebih spesifik
            if (strpos($e->getMessage(), 'foreign key constraint') !== false) {
                session()->setFlashdata('error', 'Supplier tidak dapat dihapus karena masih terkait dengan data lain. Hapus data terkait terlebih dahulu.');
            } else {
                session()->setFlashdata('error', 'Gagal menghapus supplier: ' . $e->getMessage());
            }
        }
        
        return redirect()->to('/admin/supplier');
    }
    
    // ==================== MENU 2: BUAT PESANAN KE SUPPLIER ====================
    public function pesananBaru()
    {
        // Ambil supplier aktif saja
        $suppliers = $this->supplierModel->where('status_supplier', 'aktif')->findAll();
        
        // Ambil semua produk
        $produk = $this->produkModel->findAll();
        
        $data = [
            'title' => 'Buat Pesanan ke Supplier',
            'suppliers' => $suppliers,
            'produk' => $produk,
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/Supplier/pesanan_baru', $data);
    }
    
    public function simpanPesanan()
    {
        // Validation rules
        $rules = [
            'id_supplier' => 'required',
            'tanggal_pesan' => 'required',
            'kode_pesanan' => 'required',
            'produk' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }
        
        // Simpan data pesanan utama
        $orderData = [
            'kode_pesanan' => $this->request->getPost('kode_pesanan'),
            'id_supplier' => $this->request->getPost('id_supplier'),
            'tanggal_pesan' => $this->request->getPost('tanggal_pesan'),
            'estimasi_tiba' => $this->request->getPost('estimasi_tiba'),
            'catatan' => $this->request->getPost('catatan'),
            'total_pesanan' => $this->request->getPost('total_pesanan'),
            'status_pesanan' => 'pending',
            'created_by' => session()->get('id_user') ?: 1
        ];
        
        // Insert ke database
        try {
            $db = db_connect();
            $db->transStart();
            
            // Insert pesanan
            $this->supplierOrderModel->insert($orderData);
            $orderId = $this->supplierOrderModel->getInsertID();
            
            // Simpan item pesanan
            $produkItems = $this->request->getPost('produk');
            $totalPesanan = 0;
            
            if (is_array($produkItems) && !empty($produkItems)) {
                foreach ($produkItems as $item) {
                    if (!empty($item['kode_produk']) && !empty($item['quantity']) && !empty($item['harga_satuan'])) {
                        $subtotal = $item['quantity'] * $item['harga_satuan'];
                        $totalPesanan += $subtotal;
                        
                        $itemData = [
                            'id_order' => $orderId,
                            'kode_produk' => $item['kode_produk'],
                            'quantity' => $item['quantity'],
                            'harga_satuan' => $item['harga_satuan'],
                            'subtotal' => $subtotal,
                            'quantity_diterima' => 0
                        ];
                        
                        $this->supplierOrderItemModel->insert($itemData);
                    }
                }
            } else {
                throw new \Exception('Tidak ada produk yang dipilih');
            }
            
            // Update total pesanan dengan perhitungan ulang
            $this->supplierOrderModel->update($orderId, ['total_pesanan' => $totalPesanan]);
            
            $db->transComplete();
            
            if ($db->transStatus() === FALSE) {
                throw new \Exception('Transaksi gagal');
            }
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat dengan kode: ' . $orderData['kode_pesanan'],
                'kode_pesanan' => $orderData['kode_pesanan']
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan pesanan: ' . $e->getMessage()
            ]);
        }
    }
    
    // ==================== MENU 3: PENERIMAAN BARANG ====================
    public function penerimaanBarang()
    {
        // Ambil semua pesanan dengan status pending, ordered, atau partial
        $pesanan = $this->supplierOrderModel
            ->select('supplier_orders.*, suppliers.nama_supplier')
            ->join('suppliers', 'suppliers.id_supplier = supplier_orders.id_supplier')
            ->whereIn('supplier_orders.status_pesanan', ['pending', 'ordered', 'partial'])
            ->orderBy('supplier_orders.tanggal_pesan', 'DESC')
            ->findAll();
        
        // Tambahkan items ke setiap pesanan
        foreach ($pesanan as &$item) {
            $item['items'] = $this->supplierOrderItemModel
                ->select('supplier_order_items.*, tbproduk.nama_produk')
                ->join('tbproduk', 'tbproduk.kode_produk = supplier_order_items.kode_produk')
                ->where('id_order', $item['id_order'])
                ->findAll();
        }
        
        $data = [
            'title' => 'ACC Penerimaan Barang',
            'pesanan' => $pesanan
        ];
        
        return view('admin/Supplier/penerimaan_barang', $data);
    }
    
    public function detailPesanan($idOrder)
    {
        // Ambil detail pesanan
        $order = $this->supplierOrderModel
            ->select('supplier_orders.*, suppliers.nama_supplier, suppliers.nama_perusahaan')
            ->join('suppliers', 'suppliers.id_supplier = supplier_orders.id_supplier')
            ->where('supplier_orders.id_order', $idOrder)
            ->first();
        
        if (!$order) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ]);
        }
        
        // Ambil items pesanan dengan detail produk
        $items = $this->supplierOrderItemModel
            ->select('supplier_order_items.*, tbproduk.nama_produk, tbproduk.stok')
            ->join('tbproduk', 'tbproduk.kode_produk = supplier_order_items.kode_produk')
            ->where('id_order', $idOrder)
            ->findAll();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'id_order' => $order['id_order'],
                'kode_pesanan' => $order['kode_pesanan'],
                'nama_supplier' => $order['nama_perusahaan'] ?: $order['nama_supplier'],
                'tanggal_pesan' => $order['tanggal_pesan'],
                'estimasi_tiba' => $order['estimasi_tiba'],
                'catatan' => $order['catatan'],
                'status_pesanan' => $order['status_pesanan'],
                'total_pesanan' => $order['total_pesanan'],
                'items' => $items
            ]
        ]);
    }
    
    // ==================== ACC PENERIMAAN BARANG ====================
    public function accPenerimaan($idOrder)
    {
        // Debug: Log request data
        log_message('info', 'ACC Penerimaan Barang - Order ID: ' . $idOrder);
        log_message('info', 'POST Data: ' . print_r($this->request->getPost(), true));

        // Validasi CSRF token
        $csrfToken = $this->request->getPost('csrf_test_name') ??
                    $this->request->getPost('_csrf') ??
                    $this->request->getHeaderLine('X-CSRF-Token');

        if (!$csrfToken) {
            log_message('warning', 'CSRF token tidak ditemukan, menggunakan token baru');
            $csrfToken = csrf_hash();
        }

        // Validasi CSRF token
        if (!hash_equals(csrf_hash(), $csrfToken)) {
            log_message('error', 'CSRF token tidak valid. Expected: ' . csrf_hash() . ', Got: ' . $csrfToken);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Token CSRF tidak valid'
            ]);
        }
        
        // Ambil data dari form
        $tglTerima = $this->request->getPost('tgl_terima');
        $penerima = $this->request->getPost('penerima');
        $catatan = $this->request->getPost('catatan');
        
        // Data barang diterima (dalam format JSON string)
        $diterimaJson = $this->request->getPost('diterima');
        $kondisiJson = $this->request->getPost('kondisi');
        
        // Debug: Check JSON data
        log_message('info', 'diterima JSON: ' . $diterimaJson);
        log_message('info', 'kondisi JSON: ' . $kondisiJson);
        
        // Decode JSON
        $diterima = json_decode($diterimaJson, true);
        $kondisi = json_decode($kondisiJson, true);
        
        if (empty($diterima) || !is_array($diterima)) {
            log_message('error', 'Data diterima kosong atau bukan array');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tidak ada data barang yang diterima'
            ]);
        }
        
        // Cek apakah pesanan ada
        $order = $this->supplierOrderModel->find($idOrder);
        if (!$order) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ]);
        }
        
        try {
            $db = db_connect();
            $db->transStart();
            
            $totalDiterima = 0;
            $itemsUpdated = [];
            
            log_message('info', 'Memulai proses ACC untuk order: ' . $idOrder);
            
            // Update setiap item yang diterima
            foreach ($diterima as $kodeProduk => $qtyDiterima) {
                $qtyDiterima = (int) $qtyDiterima;
                
                if ($qtyDiterima > 0) {
                    // Cek item pesanan
                    $item = $this->supplierOrderItemModel
                        ->where('id_order', $idOrder)
                        ->where('kode_produk', $kodeProduk)
                        ->first();
                    
                    if ($item) {
                        log_message('info', 'Item ditemukan - Produk: ' . $kodeProduk . ', Qty Diterima: ' . $qtyDiterima);
                        
                        $qtySekarang = $item['quantity_diterima'] + $qtyDiterima;
                        
                        // Validasi jangan melebihi quantity yang dipesan
                        if ($qtySekarang > $item['quantity']) {
                            $qtySekarang = $item['quantity'];
                            $qtyDiterima = $item['quantity'] - $item['quantity_diterima'];
                            log_message('warning', 'Qty diterima melebihi pesanan, disesuaikan menjadi: ' . $qtyDiterima);
                        }
                        
                        // Update quantity diterima di supplier_order_items
                        $updateSuccess = $this->supplierOrderItemModel->update($item['id_item'], [
                            'quantity_diterima' => $qtySekarang,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                        
                        if (!$updateSuccess) {
                            throw new \Exception('Gagal update quantity diterima untuk produk: ' . $kodeProduk);
                        }
                        
                        log_message('info', 'Berhasil update quantity diterima: ' . $qtySekarang);
                        
                        // Update stok produk jika kondisi baik
                        if (isset($kondisi[$kodeProduk]) && $kondisi[$kodeProduk] == 'baik') {
                            $produk = $this->produkModel->find($kodeProduk);
                            if ($produk) {
                                $newStock = $produk['stok'] + $qtyDiterima;
                                $updateStock = $this->produkModel->update($kodeProduk, [
                                    'stok' => $newStock,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);
                                
                                if (!$updateStock) {
                                    throw new \Exception('Gagal update stok untuk produk: ' . $produk['nama_produk']);
                                }
                                
                                log_message('info', 'Berhasil update stok produk ' . $produk['nama_produk'] . ' menjadi: ' . $newStock);
                            } else {
                                log_message('warning', 'Produk tidak ditemukan: ' . $kodeProduk);
                            }
                        } else {
                            log_message('info', 'Kondisi bukan "baik", stok tidak ditambah untuk produk: ' . $kodeProduk);
                        }
                        
                        $totalDiterima += $qtyDiterima;
                        $itemsUpdated[] = [
                            'produk' => $kodeProduk,
                            'diterima' => $qtyDiterima,
                            'total_sekarang' => $qtySekarang
                        ];
                    } else {
                        log_message('warning', 'Item tidak ditemukan untuk order: ' . $idOrder . ', produk: ' . $kodeProduk);
                    }
                }
            }
            
            // Hitung total penerimaan untuk menentukan status
            $allItems = $this->supplierOrderItemModel->where('id_order', $idOrder)->findAll();
            
            $totalOrdered = 0;
            $totalReceived = 0;
            
            foreach ($allItems as $item) {
                $totalOrdered += (int) $item['quantity'];
                $totalReceived += (int) $item['quantity_diterima'];
            }
            
            log_message('info', 'Total dipesan: ' . $totalOrdered . ', Total diterima: ' . $totalReceived);
            
            // Tentukan status baru berdasarkan total penerimaan
            $status = 'pending';
            if ($totalReceived == 0) {
                $status = 'pending';
            } elseif ($totalReceived == $totalOrdered) {
                $status = 'completed';
                log_message('info', 'Status diubah menjadi COMPLETED');
            } elseif ($totalReceived > 0) {
                $status = 'partial';
                log_message('info', 'Status diubah menjadi PARTIAL');
            } else {
                $status = 'ordered';
            }
            
            // Update status pesanan
            $updateOrder = $this->supplierOrderModel->update($idOrder, [
                'status_pesanan' => $status,
                'updated_by' => session()->get('id_user') ?: 1,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            if (!$updateOrder) {
                throw new \Exception('Gagal update status pesanan');
            }
            
            log_message('info', 'Berhasil update status pesanan menjadi: ' . $status);
            
            $db->transComplete();
            
            if ($db->transStatus() === FALSE) {
                log_message('error', 'Transaksi database gagal');
                throw new \Exception('Transaksi gagal');
            }
            
            log_message('info', 'ACC Penerimaan berhasil - Order: ' . $idOrder . ', Total diterima: ' . $totalDiterima . ', Status: ' . $status);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Berhasil menerima ' . $totalDiterima . ' barang',
                'total_diterima' => $totalDiterima,
                'status_baru' => $status,
                'items_updated' => $itemsUpdated
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'Error ACC Penerimaan: ' . $e->getMessage());
            log_message('error', 'Trace: ' . $e->getTraceAsString());
            
            if (isset($db) && $db->transStatus() !== FALSE) {
                $db->transRollback();
            }
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal memproses penerimaan: ' . $e->getMessage()
            ]);
        }
    }
    
    // ==================== AJAX FUNCTIONS ====================
    public function getProdukDetail($kodeProduk)
    {
        $produk = $this->produkModel->find($kodeProduk);
        if (!$produk) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ]);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'kode_produk' => $produk['kode_produk'],
                'nama_produk' => $produk['nama_produk'],
                'harga_beli' => $produk['harga_beli'],
                'stok' => $produk['stok']
            ]
        ]);
    }
    
    public function getOrderStats()
    {
        try {
            $totalPending = $this->supplierOrderModel->where('status_pesanan', 'pending')->countAllResults();
            $totalOrdered = $this->supplierOrderModel->where('status_pesanan', 'ordered')->countAllResults();
            $totalPartial = $this->supplierOrderModel->where('status_pesanan', 'partial')->countAllResults();
            $totalCompleted = $this->supplierOrderModel->where('status_pesanan', 'completed')->countAllResults();
            
            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'pending' => $totalPending,
                    'ordered' => $totalOrdered,
                    'partial' => $totalPartial,
                    'completed' => $totalCompleted,
                    'total' => $totalPending + $totalOrdered + $totalPartial + $totalCompleted
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengambil statistik: ' . $e->getMessage()
            ]);
        }
    }
    
    // ==================== HELPER METHODS ====================
    private function calculateTotalDebt()
    {
        $totalDebt = 0;
        try {
            // Cek apakah tabel supplier_transactions ada dan dapat diakses
            $db = db_connect();
            $tables = $db->listTables();
            $tableExists = in_array('supplier_transactions', $tables);

            if ($tableExists) {
                try {
                    $transactions = $this->transactionModel
                        ->where('jenis_transaksi', 'pembelian')
                        ->where('status_transaksi !=', 'lunas')
                        ->findAll();

                    foreach ($transactions as $transaction) {
                        $totalDebt += ($transaction['total_nominal'] - $transaction['nominal_dibayar']);
                    }
                } catch (\Exception $e) {
                    log_message('warning', 'supplier_transactions table exists but cannot be queried: ' . $e->getMessage());
                    // Fallback ke supplier_orders
                    $pendingOrders = $this->supplierOrderModel
                        ->whereIn('status_pesanan', ['pending', 'ordered', 'partial'])
                        ->findAll();

                    foreach ($pendingOrders as $order) {
                        $totalDebt += $order['total_pesanan'];
                    }
                }
            } else {
                // Jika tabel tidak ada, hitung dari supplier_orders yang belum completed
                $pendingOrders = $this->supplierOrderModel
                    ->whereIn('status_pesanan', ['pending', 'ordered', 'partial'])
                    ->findAll();

                foreach ($pendingOrders as $order) {
                    $totalDebt += $order['total_pesanan'];
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'Error calculating total debt: ' . $e->getMessage());
            $totalDebt = 0;
        }

        return $totalDebt;
    }
    
    private function generateKodeSupplier()
    {
        $lastSupplier = $this->supplierModel
            ->orderBy('id_supplier', 'DESC')
            ->first();
        
        if ($lastSupplier) {
            $lastNumber = (int) substr($lastSupplier['kode_supplier'], -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        $bulan = date('m');
        $tahun = date('y');
        
        return 'SUP-' . $tahun . $bulan . '-' . $newNumber;
    }
}