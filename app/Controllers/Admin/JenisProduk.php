<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JenisProdukModel;
use App\Models\ProdukModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class JenisProduk extends BaseController
{
    protected $jenisProdukModel;
    protected $produkModel;

    public function __construct()
    {
        $this->jenisProdukModel = new JenisProdukModel();
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        // Hitung jumlah produk untuk setiap jenis
        $jenis_produk = $this->jenisProdukModel->findAll();
        $produk_counts = [];
        
        foreach ($jenis_produk as $jp) {
            $produk_counts[$jp['kode_jenis']] = $this->produkModel->where('kode_jenis', $jp['kode_jenis'])->countAllResults();
        }

        $data = [
            'title' => 'Jenis Produk',
            'jenis_produk' => $jenis_produk,
            'produk_counts' => $produk_counts
        ];
        return view('admin/jenis_produk/index', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_jenis' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'nama_jenis' => $this->request->getPost('nama_jenis')
        ];

        if ($this->jenisProdukModel->save($data)) {
            return redirect()->to('/admin/jenis-produk')->with('success', 'Jenis produk berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Jenis produk gagal ditambahkan');
        }
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_jenis' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'nama_jenis' => $this->request->getPost('nama_jenis')
        ];

        if ($this->jenisProdukModel->update($id, $data)) {
            return redirect()->to('/admin/jenis-produk')->with('success', 'Jenis produk berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Jenis produk gagal diupdate');
        }
    }

    public function delete($id)
    {
        // Cek apakah ada produk yang menggunakan jenis produk ini
        $produkCount = $this->produkModel->where('kode_jenis', $id)->countAllResults();
        
        if ($produkCount > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus jenis produk karena masih ada ' . $produkCount . ' produk yang menggunakan jenis ini. Silakan hapus atau pindahkan produk terlebih dahulu.');
        }

        try {
            if ($this->jenisProdukModel->delete($id)) {
                return redirect()->to('/admin/jenis-produk')->with('success', 'Jenis produk berhasil dihapus');
            } else {
                return redirect()->back()->with('error', 'Jenis produk gagal dihapus');
            }
        } catch (DatabaseException $e) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus jenis produk karena masih ada produk yang menggunakan jenis ini.');
        }
    }
}