<?php

use App\Controllers\Auth;
use App\Controllers\Dashboard;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->get('/register', 'Auth::register');
$routes->post('/auth/loginProcess', 'Auth::loginProcess');
$routes->post('/auth/registerProcess', 'Auth::registerProcess');
$routes->get('/logout', 'Auth::logout');

// Dashboard
$routes->get('/dashboard', 'Dashboard::index');

// Admin Routes
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    
    // Data Kasir
    $routes->get('kasir', 'Admin\DataKasir::index');
    $routes->get('kasir/create', 'Admin\DataKasir::create');
    $routes->post('kasir/store', 'Admin\DataKasir::store');
    $routes->get('kasir/edit/(:num)', 'Admin\DataKasir::edit/$1');
    $routes->post('kasir/update/(:num)', 'Admin\DataKasir::update/$1');
    $routes->get('kasir/delete/(:num)', 'Admin\DataKasir::delete/$1');
    
    // Jenis Produk
    $routes->get('jenis-produk', 'Admin\JenisProduk::index');
    $routes->post('jenis-produk/store', 'Admin\JenisProduk::store');
    $routes->post('jenis-produk/update/(:num)', 'Admin\JenisProduk::update/$1');
    $routes->get('jenis-produk/delete/(:num)', 'Admin\JenisProduk::delete/$1');
    
    // Data Produk
    $routes->get('produk', 'Admin\DataProduk::index');
    $routes->get('produk/create', 'Admin\DataProduk::create');
    $routes->post('produk/store', 'Admin\DataProduk::store');
    $routes->get('produk/edit/(:num)', 'Admin\DataProduk::edit/$1');
    $routes->post('produk/update/(:num)', 'Admin\DataProduk::update/$1');
    $routes->get('produk/delete/(:num)', 'Admin\DataProduk::delete/$1');
    // TAMBAHKAN ROUTE RIWAYAT STOK
    $routes->get('produk/riwayat-stok/(:num)', 'Admin\DataProduk::riwayatStok/$1');
    
    // BARCODE ROUTES
    $routes->get('barcode/generate/(:any)', 'Admin\Barcode::generate/$1');
    $routes->get('produk/generate-barcode-existing', 'Admin\DataProduk::generateBarcodeForExisting');
    $routes->get('produk/scan-barcode', 'Admin\DataProduk::scanBarcode');
    
    // Laporan
    $routes->get('laporan', 'Admin\Laporan::index');
    
    // Riwayat Transaksi (Admin)
    $routes->get('riwayat-transaksi', 'Admin\RiwayatTransaksi::index');
    $routes->get('riwayat-transaksi/detail/(:any)', 'Admin\RiwayatTransaksi::detail/$1');
    $routes->get('riwayat-transaksi/print/(:any)', 'Admin\RiwayatTransaksi::printNota/$1');
    
    // ==================== SUPPLIER ROUTES (COMPLETE) ====================
    $routes->group('supplier', function($routes) {
        // ===== DATA SUPPLIER =====
        $routes->get('/', 'Admin\Supplier::index'); // data_supplier/index
        $routes->get('create', 'Admin\Supplier::create'); // data_supplier/create
        $routes->post('store', 'Admin\Supplier::store');
        $routes->get('edit/(:num)', 'Admin\Supplier::edit/$1'); // data_supplier/edit
        $routes->post('update/(:num)', 'Admin\Supplier::update/$1');
        $routes->get('detail/(:num)', 'Admin\Supplier::detail/$1'); // data_supplier/detail
        $routes->get('delete/(:num)', 'Admin\Supplier::delete/$1');
        
        // ===== MENU 2: BUAT PESANAN KE SUPPLIER =====
        $routes->get('pesanan-baru', 'Admin\Supplier::pesananBaru');
        $routes->post('pesanan-baru/simpan', 'Admin\Supplier::simpanPesanan');
        
        // ===== MENU 3: PENERIMAAN BARANG =====
        $routes->get('penerimaan-barang', 'Admin\Supplier::penerimaanBarang');
        $routes->get('detail-pesanan/(:num)', 'Admin\Supplier::detailPesanan/$1');
        $routes->post('penerimaan-barang/acc/(:num)', 'Admin\Supplier::accPenerimaan/$1');
        
        // ===== AJAX FUNCTIONS UNTUK PESANAN =====
        $routes->get('get-produk/(:num)', 'Admin\Supplier::getProdukDetail/$1');
        $routes->get('order-stats', 'Admin\Supplier::getOrderStats');
        
        // ===== PEMBELIAN =====
        $routes->get('pembelian', 'Admin\Supplier::pembelian'); // pembelian/index
        $routes->get('pembelian/create', 'Admin\Supplier::createPembelian'); // pembelian/create
        $routes->post('pembelian/store', 'Admin\Supplier::storePembelian');
        $routes->get('pembelian/detail/(:num)', 'Admin\Supplier::detailPembelian/$1'); // pembelian/detail
        $routes->get('pembelian/edit/(:num)', 'Admin\Supplier::editPembelian/$1'); // pembelian/edit
        $routes->post('pembelian/update/(:num)', 'Admin\Supplier::updatePembelian/$1');
        $routes->get('pembelian/delete/(:num)', 'Admin\Supplier::deletePembelian/$1');
        $routes->get('pembelian/print/(:num)', 'Admin\Supplier::printPembelian/$1');
        
        // ===== PEMBAYARAN =====
        $routes->get('pembayaran', 'Admin\Supplier::pembayaran'); // pembayaran/index
        $routes->get('pembayaran/create', 'Admin\Supplier::createPembayaran'); // pembayaran/create
        $routes->post('pembayaran/store', 'Admin\Supplier::storePembayaran');
        $routes->get('pembayaran/detail/(:num)', 'Admin\Supplier::detailPembayaran/$1'); // pembayaran/detail
        
        // ===== RETUR =====
        $routes->get('retur', 'Admin\Supplier::retur'); // retur/index
        $routes->get('retur/create', 'Admin\Supplier::createRetur'); // retur/create
        $routes->post('retur/store', 'Admin\Supplier::storeRetur');
        $routes->get('retur/detail/(:num)', 'Admin\Supplier::detailRetur/$1'); // retur/detail
        $routes->post('retur/approve/(:num)', 'Admin\Supplier::approveRetur/$1');
        $routes->post('retur/reject/(:num)', 'Admin\Supplier::rejectRetur/$1');
        
        // ===== HUTANG =====
        $routes->get('hutang', 'Admin\Supplier::hutang'); // hutang/index
        $routes->get('hutang/create', 'Admin\Supplier::createHutang'); // hutang/create
        $routes->post('hutang/store', 'Admin\Supplier::storeHutang');
        $routes->get('hutang/detail/(:num)', 'Admin\Supplier::detailHutang/$1'); // hutang/detail
        
        // ===== RIWAYAT (Transactions) =====
        $routes->get('riwayat', 'Admin\Supplier::riwayat'); // riwayat/index
        $routes->get('riwayat/detail/(:num)', 'Admin\Supplier::detailRiwayat/$1'); // riwayat/detail
        $routes->get('riwayat/export', 'Admin\Supplier::exportRiwayat');
        $routes->get('transactions', 'Admin\Supplier::riwayat'); // alias
        $routes->get('transactions/detail/(:num)', 'Admin\Supplier::detailRiwayat/$1');
        
        // ===== LAPORAN =====
        $routes->get('laporan', 'Admin\Supplier::laporan');
        $routes->get('laporan/hutang', 'Admin\Supplier::laporanHutang');
        $routes->get('laporan/pembelian', 'Admin\Supplier::laporanPembelian');
        $routes->get('laporan/export-excel', 'Admin\Supplier::exportExcel');
        $routes->get('laporan/export-pdf', 'Admin\Supplier::exportPdf');
        
        // ===== AJAX ENDPOINTS =====
        // Get transactions for a supplier (untuk select dropdown)
        $routes->get('get-transactions', 'Admin\Supplier::getTransactions');
        // Get transaction detail
        $routes->get('get-transaction-detail', 'Admin\Supplier::getTransactionDetail');
        // Get unpaid transactions
        $routes->get('get-unpaid-transactions', 'Admin\Supplier::getUnpaidTransactions');
        // Get supplier detail
        $routes->get('get-supplier-detail/(:num)', 'Admin\Supplier::getSupplierDetail/$1');
        // Send reminder
        $routes->post('send-reminder', 'Admin\Supplier::sendReminder');
        // Approve retur via AJAX
        $routes->post('approve-retur', 'Admin\Supplier::approveReturAjax');
        // Reject retur via AJAX
        $routes->post('reject-retur', 'Admin\Supplier::rejectReturAjax');
        // Export data
        $routes->get('export-data', 'Admin\Supplier::exportData');
    });
});

// Kasir Routes
$routes->group('kasir', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Kasir\Dashboard::index');
    
    // Transaksi
    $routes->get('transaksi', 'Kasir\Transaksi::index');
    $routes->get('transaksi/get-produk/(:num)', 'Kasir\Transaksi::getProduk/$1');
    $routes->post('transaksi/process', 'Kasir\Transaksi::process');
    
    // Scan Barcode
    $routes->get('transaksi/scan-barcode', 'Kasir\Transaksi::scanBarcode');

    
    
    // Riwayat Transaksi (Kasir)
    $routes->get('riwayat-transaksi', 'Kasir\RiwayatTransaksi::index');
    $routes->get('riwayat-transaksi/detail/(:any)', 'Kasir\RiwayatTransaksi::detail/$1');
    $routes->get('riwayat-transaksi/print/(:any)', 'Kasir\RiwayatTransaksi::printNota/$1');

    $routes->get('time-check', 'Auth::checkServerTime');
});
// ==================== REST API UNTUK ANDROID ====================
$routes->group('api', function ($routes) {

    // Endpoint login tidak butuh token (justru untuk dapat token)
    $routes->post('login', 'Api\AuthApi::login');

    // Endpoint di bawah ini WAJIB kirim header Authorization: Bearer <token>
    $routes->group('', ['filter' => 'apiAuth'], function ($routes) {
        $routes->post('logout', 'Api\AuthApi::logout');
        $routes->get('produk', 'Api\ProdukApi::index');
        $routes->post('transaksi', 'Api\TransaksiApi::store');
        $routes->get('riwayat-transaksi', 'Api\RiwayatApi::index');
        $routes->get('riwayat-transaksi/detail/(:any)', 'Api\RiwayatApi::detail/$1');
        $routes->get('shift-kas/aktif', 'Api\ShiftKasApi::aktif');
        $routes->post('shift-kas/buka', 'Api\ShiftKasApi::buka');
        $routes->post('shift-kas/tutup', 'Api\ShiftKasApi::tutup');
    });
});