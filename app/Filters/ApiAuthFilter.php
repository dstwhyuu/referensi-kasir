<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\LoginModel;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (empty($authHeader) || !preg_match('/Bearer\s+(\S+)/', $authHeader, $matches)) {
            return service('response')->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Token tidak ditemukan, silakan login kembali'
            ]);
        }

        $token = $matches[1];
        $loginModel = new LoginModel();
        $user = $loginModel->where('api_token', $token)->first();

        if (!$user) {
            return service('response')->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Token tidak valid atau sudah kadaluarsa'
            ]);
        }

        // Simpan data user yang login ke request, biar bisa dipakai di controller lain
        $request->apiUser = $user;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak perlu apa-apa di sini
    }
}