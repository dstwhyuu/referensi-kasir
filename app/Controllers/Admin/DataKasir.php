<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KasirModel;

class DataKasir extends BaseController
{
    protected $kasirModel;

    public function __construct()
    {
        $this->kasirModel = new KasirModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Kasir',
            'kasir' => $this->kasirModel->getKasir()
        ];
        return view('admin/kasir/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kasir',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/kasir/create', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => [
                'rules' => 'required|is_unique[tblogin.username]',
                'errors' => [
                    'required' => 'Username harus diisi',
                    'is_unique' => 'Username sudah digunakan, silakan pilih username lain.'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Password harus diisi',
                    'min_length' => 'Password harus minimal 6 karakter'
                ]
            ],
            'nama_lengkap' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama lengkap harus diisi'
                ]
            ],
            'shift' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Shift harus dipilih'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'level' => 'kasir',
            'shift' => $this->request->getPost('shift')
        ];

        if ($this->kasirModel->save($data)) {
            return redirect()->to('/admin/kasir')->with('success', 'Data kasir berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Data kasir gagal ditambahkan');
        }
    }

    public function edit($id)
    {
        $kasir = $this->kasirModel->find($id);
        if (!$kasir) {
            return redirect()->to('/admin/kasir')->with('error', 'Data kasir tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Kasir',
            'kasir' => $kasir,
            'validation' => \Config\Services::validation()
        ];
        return view('admin/kasir/edit', $data);
    }

    public function update($id)
    {
        $kasir = $this->kasirModel->find($id);
        if (!$kasir) {
            return redirect()->to('/admin/kasir')->with('error', 'Data kasir tidak ditemukan');
        }
        
        // Cek apakah username berubah
        $usernameRules = 'required';
        if ($this->request->getPost('username') != $kasir['username']) {
            $usernameRules .= '|is_unique[tblogin.username]';
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => [
                'rules' => $usernameRules,
                'errors' => [
                    'required' => 'Username harus diisi',
                    'is_unique' => 'Username sudah digunakan, silakan pilih username lain.'
                ]
            ],
            'password' => [
                'rules' => 'permit_empty|min_length[6]',
                'errors' => [
                    'min_length' => 'Password harus minimal 6 karakter'
                ]
            ],
            'nama_lengkap' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama lengkap harus diisi'
                ]
            ],
            'shift' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Shift harus dipilih'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'shift' => $this->request->getPost('shift')
        ];

        // Update password hanya jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($this->kasirModel->update($id, $data)) {
            return redirect()->to('/admin/kasir')->with('success', 'Data kasir berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Data kasir gagal diupdate');
        }
    }

    public function delete($id)
    {
        $kasir = $this->kasirModel->find($id);
        if (!$kasir) {
            return redirect()->to('/admin/kasir')->with('error', 'Data kasir tidak ditemukan');
        }

        if ($this->kasirModel->delete($id)) {
            return redirect()->to('/admin/kasir')->with('success', 'Data kasir berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Data kasir gagal dihapus');
        }
    }
}