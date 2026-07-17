<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\JenisProdukModel;

class DataProduk extends BaseController
{
    protected $produkModel;
    protected $jenisProdukModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->jenisProdukModel = new JenisProdukModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        
        if ($keyword) {
            $produk = $this->produkModel->searchProduk($keyword);
        } else {
            $produk = $this->produkModel->getProdukWithJenis();
        }

        $data = [
            'title' => 'Data Produk',
            'produk' => $produk,
            'keyword' => $keyword
        ];
        return view('admin/produk/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Produk',
            'jenis_produk' => $this->jenisProdukModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/produk/create', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_produk' => 'required',
            'kode_jenis' => 'required',
            'harga_beli' => 'required|numeric',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric|greater_than[0]',
            'tanggal_exp' => 'required|valid_date',
            'foto_produk' => 'uploaded[foto_produk]|max_size[foto_produk,1024]|is_image[foto_produk]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $hargaBeli = (float) $this->request->getPost('harga_beli');
        $hargaJual = (float) $this->request->getPost('harga');

        if ($hargaJual < $hargaBeli) {
            return redirect()->back()->withInput()->with('errors', ['Harga jual tidak boleh kurang dari harga beli']);
        }

        $fileFoto = $this->request->getFile('foto_produk');

        if (!$fileFoto || !$fileFoto->isValid()) {
            return redirect()->back()->withInput()->with('errors', ['File foto produk wajib diupload dan valid']);
        }

        $namaFoto = $fileFoto->getRandomName();
        $fileFoto->move('uploads/produk', $namaFoto);
    

        $barcode = $this->produkModel->generateBarcode();

        $data = [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kode_jenis' => $this->request->getPost('kode_jenis'),
            'harga_beli' => $this->request->getPost('harga_beli'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'tanggal_exp' => $this->request->getPost('tanggal_exp'),
            'foto_produk' => $namaFoto,
            'barcode' => $barcode
        ];

        if ($this->produkModel->save($data)) {
            return redirect()->to('/admin/produk')->with('success', 'Produk berhasil ditambahkan dengan barcode: ' . $barcode);
        } else {
            return redirect()->back()->withInput()->with('error', 'Produk gagal ditambahkan');
        }
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Produk',
            'produk' => $this->produkModel->find($id),
            'jenis_produk' => $this->jenisProdukModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/produk/edit', $data);
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_produk' => 'required',
            'kode_jenis' => 'required',
            'harga_beli' => 'required|numeric',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric|greater_than[0]',
            'tanggal_exp' => 'required|valid_date'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $hargaBeli = (float) $this->request->getPost('harga_beli');
        $hargaJual = (float) $this->request->getPost('harga');

        if ($hargaJual < $hargaBeli) {
            return redirect()->back()->withInput()->with('errors', ['Harga jual tidak boleh kurang dari harga beli']);
        }

        $produk = $this->produkModel->find($id);
        $namaFoto = $produk['foto_produk'];

        $fileFoto = $this->request->getFile('foto_produk');
        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            if ($namaFoto != 'default.jpg') {
                unlink('uploads/produk/' . $namaFoto);
            }
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/produk', $namaFoto);
        }

        $data = [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kode_jenis' => $this->request->getPost('kode_jenis'),
            'harga_beli' => $this->request->getPost('harga_beli'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'tanggal_exp' => $this->request->getPost('tanggal_exp'),
            'foto_produk' => $namaFoto
        ];

        if (empty($produk['barcode'])) {
            $data['barcode'] = $this->produkModel->generateBarcode();
        }

        if ($this->produkModel->update($id, $data)) {
            return redirect()->to('/admin/produk')->with('success', 'Produk berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Produk gagal diupdate');
        }
    }

    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        
        if ($this->produkModel->delete($id)) {
            if ($produk['foto_produk'] != 'default.jpg') {
                unlink('uploads/produk/' . $produk['foto_produk']);
            }
            return redirect()->to('/admin/produk')->with('success', 'Produk berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Produk gagal dihapus');
        }
    }

    public function generateBarcodeForExisting()
    {
        $count = $this->produkModel->updateBarcodeForExistingProducts();
        return redirect()->to('/admin/produk')->with('success', 'Berhasil generate barcode untuk ' . $count . ' produk');
    }

    public function scanBarcode()
    {
        $barcode = $this->request->getGet('barcode');
        
        if (!$barcode) {
            return $this->response->setJSON(['success' => false, 'message' => 'Barcode tidak ditemukan']);
        }

        $produk = $this->produkModel->getProdukByBarcode($barcode);
        
        if ($produk) {
            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'kode_produk' => $produk['kode_produk'],
                    'nama_produk' => $produk['nama_produk'],
                    'harga_beli' => $produk['harga_beli'],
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

    // ==================== METHOD BARU: RIWAYAT STOK ====================
    public function riwayatStok($kode_produk)
    {
        $riwayat = $this->produkModel->getRiwayatStok($kode_produk);
        
        if (!$riwayat) {
            return redirect()->to('/admin/produk')->with('error', 'Produk tidak ditemukan');
        }

        $data = [
            'title' => 'Riwayat Stok - ' . $riwayat['produk']['nama_produk'],
            'riwayat' => $riwayat,
            'produk' => $riwayat['produk']
        ];

        return view('admin/produk/riwayat_stok', $data);
    }
}