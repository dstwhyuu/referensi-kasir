<?php

namespace App\Controllers;

use App\Models\LoginModel;

class Auth extends BaseController
{
    protected $loginModel;

    public function __construct()
    {
        $this->loginModel = new LoginModel();
        helper(['form', 'url', 'shift']);
    }

    public function login()
    {
        $data = [
            'title' => 'Login - Program Kasir'
        ];
        return view('auth/login', $data);
    }

    public function register()
    {
        $data = [
            'title' => 'Register Akun'
        ];
        return view('auth/register', $data);
    }

    public function loginProcess()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input kosong
        if (empty($username)) {
            session()->setFlashdata('error', 'Username harus diisi!');
            return redirect()->to('/login');
        }

        if (empty($password)) {
            session()->setFlashdata('error', 'Password harus diisi!');
            return redirect()->to('/login');
        }
    
        $user = $this->loginModel->getUserByUsername($username);
    
        if ($user) {
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                
                // Set timezone Bali untuk validasi
                date_default_timezone_set('Asia/Makassar');
                $currentTime = date('H:i');
                $currentDate = date('d-m-Y');
                
                // Cek jika user adalah kasir, validasi shift
                if ($user['level'] == 'kasir') {
                    $shiftValidation = checkShiftKasir($user['shift']);
                    
                    if (!$shiftValidation) {
                        $shiftInfo = $user['shift'] == '1' ? '07:00-15:00' : '15:00-23:00';
                        session()->setFlashdata('error',
                            "⏰ <strong>Akses Ditolak - Di Luar Jam Shift</strong><br><br>" .
                            "Shift Anda: <strong>$shiftInfo</strong><br>" .
                            "Waktu Sekarang: <strong>$currentTime WITA</strong><br>" .
                            "Tanggal: <strong>$currentDate</strong><br><br>" .
                            "<small>Silakan login sesuai dengan jam shift Anda.</small>"
                        );
                        return redirect()->to('/login');
                    }
                }

                // Set session
                $sessionData = [
                    'kode_login' => $user['kode_login'],
                    'username' => $user['username'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'level' => $user['level'],
                    'shift' => $user['shift'],
                    'logged_in' => true,
                    'timezone' => 'Asia/Makassar',
                    'login_time' => date('Y-m-d H:i:s')
                ];
                session()->set($sessionData);

                // Log login activity
                log_message('info', "User {$user['username']} ({$user['level']}) logged in at " . date('Y-m-d H:i:s'));

                // Redirect berdasarkan level
                if ($user['level'] == 'admin') {
                    return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
                } else {
                    $shiftInfo = getShiftInfo($user['shift']);
                    return redirect()->to('/kasir/dashboard')->with('success',
                        "Selamat datang, {$user['nama_lengkap']}!<br>
                        <strong>Shift:</strong> {$shiftInfo['name']} ({$shiftInfo['hours']})<br>
                        <strong>Waktu:</strong> $currentTime WITA"
                    );
                }
    
            } else {
                session()->setFlashdata('error', 'Password salah!');
                log_message('warning', "Failed login attempt for username: $username - Wrong password");
            }
        } else {
            session()->setFlashdata('error', 'Username tidak ditemukan!');
            log_message('warning', "Failed login attempt for non-existent username: $username");
        }
    
        return redirect()->to('/login');
    }

    public function registerProcess()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'Username' => [
                'rules' => 'required|min_length[3]|max_length[100]|is_unique[tblogin.username]',
                'errors' => [
                    'required' => 'Username harus diisi',
                    'min_length' => 'Username minimal 3 karakter',
                    'max_length' => 'Username maksimal 100 karakter',
                    'is_unique' => 'Username sudah digunakan, silakan pilih username lain.'
                ]
            ],
            'Password' => [
                'rules' => 'required|min_length[6]|max_length[50]',
                'errors' => [
                    'required' => 'Password harus diisi',
                    'min_length' => 'Password minimal 6 karakter',
                    'max_length' => 'Password maksimal 50 karakter'
                ]
            ],
            'NamaLengkap' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama lengkap harus diisi'
                ]
            ],
            'Level' => [
                'rules' => 'required|in_list[admin,kasir]',
                'errors' => [
                    'required' => 'Level harus dipilih',
                    'in_list' => 'Level yang dipilih tidak valid'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            session()->setFlashdata('error', $errors);
            log_message('debug', 'Registration validation errors: ' . print_r($errors, true));
            return redirect()->to('/register');
        }

        $data = [
            'username' => $this->request->getPost('Username'),
            'password' => password_hash($this->request->getPost('Password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('NamaLengkap'),
            'level' => $this->request->getPost('Level'),
            'shift' => ($this->request->getPost('Level') == 'kasir') ? $this->request->getPost('Shift') : null,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->loginModel->registerUser($data)) {
            $shiftInfo = $data['shift'] ? getShiftInfo($data['shift']) : null;
            session()->setFlashdata('success',
                'Registrasi berhasil!<br>
                <strong>Username:</strong> ' . $data['username'] . '<br>
                <strong>Level:</strong> ' . ucfirst($data['level']) .
                ($shiftInfo ? '<br><strong>Shift:</strong> ' . $shiftInfo['name'] . ' (' . $shiftInfo['hours'] . ')' : '') .
                '<br>Silakan login untuk melanjutkan.'
            );
            log_message('info', "New user registered: {$data['username']} ({$data['level']})");
            return redirect()->to('/login');
        } else {
            session()->setFlashdata('error', 'Registrasi gagal! Silakan coba lagi.');
            log_message('error', "Failed to register user: {$data['username']}");
            return redirect()->to('/register');
        }
    }

    public function logout()
    {
        $userData = session()->get();
        $username = $userData['username'] ?? 'Unknown';
        
        session()->destroy();
        
        log_message('info', "User $username logged out at " . date('Y-m-d H:i:s'));
        
        return redirect()->to('/login')->with('success', 'Anda telah berhasil logout.');
    }

    // Method untuk cek waktu server
    public function checkServerTime()
    {
        date_default_timezone_set('Asia/Makassar');
        
        $data = [
            'server_time' => date('Y-m-d H:i:s'),
            'timezone' => date_default_timezone_get(),
            'shift_1_active' => checkShiftKasir('1'),
            'shift_2_active' => checkShiftKasir('2'),
            'current_hour' => date('H'),
            'current_time' => date('H:i')
        ];
        
        return $this->response->setJSON($data);
    }
}