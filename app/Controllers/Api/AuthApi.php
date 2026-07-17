<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\LoginModel;

class AuthApi extends BaseController
{
    protected $loginModel;

    public function __construct()
    {
        $this->loginModel = new LoginModel();
    }
public function login()
{
    $json = $this->request->getJSON();

    $username = $json->username ?? null;
    $password = $json->password ?? null;

    if (empty($username) || empty($password)) {
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => 'Username dan password wajib diisi'
        ]);
    }

    $user = $this->loginModel->getUserByUsername($username);

    if (!$user || !password_verify($password, $user['password'])) {
        return $this->response->setStatusCode(401)->setJSON([
            'success' => false,
            'message' => 'Username atau password salah'
        ]);
    }

    // Validasi jam shift HANYA berlaku untuk kasir. Admin bebas kapan saja.
    if ($user['level'] === 'kasir') {
        date_default_timezone_set('Asia/Makassar');
        $shiftValidation = checkShiftKasir($user['shift']);

        if (!$shiftValidation) {
    $shiftInfo = $user['shift'] == '1' ? '07:00-15:00' : '15:00-23:00';
    return $this->response->setStatusCode(403)->setJSON([
        'success'    => false,
        'error_type' => 'shift_ditolak',
        'message'    => 'Silakan login sesuai dengan jam shift Anda.',
        'data'       => [
            'shift_info'     => $shiftInfo,
            'waktu_sekarang' => date('H:i') . ' WITA',
            'tanggal'        => date('d-m-Y'),
        ]
          ]);
    }
    }

    // Generate token acak baru setiap kali login
    $token = bin2hex(random_bytes(32));
    $this->loginModel->update($user['kode_login'], ['api_token' => $token]);

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Login berhasil',
        'token'   => $token,
        'user'    => [
            'kode_login'   => $user['kode_login'],
            'username'     => $user['username'],
            'nama_lengkap' => $user['nama_lengkap'],
            'level'        => $user['level'],
            'shift'        => $user['shift'],
        ]
    ]);
}
}