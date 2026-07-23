<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ShiftKasModel;

class ShiftKasApi extends BaseController
{
    protected $shiftKasModel;

    public function __construct()
    {
        $this->shiftKasModel = new ShiftKasModel();
    }

    // GET /api/shift-kas/aktif
    // Dicek setiap kali MainActivity dibuka di mobile: kalau data-nya null,
    // berarti kasir ini belum buka shift dan harus diminta buka shift dulu.
    public function aktif()
    {
        $user = $this->request->apiUser;

        $sesiAktif = $this->shiftKasModel->getAktifByKasir($user['kode_login']);

        if ($sesiAktif) {
            // Dihitung live (bukan dari kolom total_penjualan_tunai yang masih null selama aktif),
            // supaya mobile bisa preview "kas seharusnya" sebelum submit tutup shift.
            $sesiAktif['total_penjualan_tunai'] = $this->shiftKasModel->hitungTotalPenjualan($sesiAktif['kode_shift_sesi']);
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => $sesiAktif ?: null
        ]);
    }

    // POST /api/shift-kas/buka  { modal_awal }
    public function buka()
    {
        $user = $this->request->apiUser;

        // Jangan biarkan buka shift baru kalau masih ada yang aktif (belum ditutup)
        $sesiAktif = $this->shiftKasModel->getAktifByKasir($user['kode_login']);
        if ($sesiAktif) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Anda masih punya shift aktif yang belum ditutup. Tutup shift sebelumnya dulu.'
            ]);
        }

        $json = $this->request->getJSON();
        $modalAwal = $json->modal_awal ?? null;

        if ($modalAwal === null || $modalAwal < 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Modal awal wajib diisi dan tidak boleh negatif'
            ]);
        }

        date_default_timezone_set('Asia/Makassar');

        $kodeShiftSesi = 'SHK-' . date('YmdHis');
        $shiftUntukSesi = ($user['level'] === 'kasir') ? $user['shift'] : 'ADMIN';

        $data = [
            'kode_shift_sesi' => $kodeShiftSesi,
            'kode_kasir'      => $user['kode_login'],
            'shift'           => $shiftUntukSesi,
            'tanggal'         => date('Y-m-d'),
            'modal_awal'      => $modalAwal,
            'jam_buka'        => date('Y-m-d H:i:s'),
            'status'          => 'aktif',
        ];

        $this->shiftKasModel->insert($data);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Shift berhasil dibuka',
            'data'    => $data
        ]);
    }

    // POST /api/shift-kas/tutup  { kas_fisik_akhir }
    public function tutup()
    {
        $user = $this->request->apiUser;

        $sesiAktif = $this->shiftKasModel->getAktifByKasir($user['kode_login']);
        if (!$sesiAktif) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Tidak ada shift aktif untuk ditutup'
            ]);
        }

        $json = $this->request->getJSON();
        $kasFisikAkhir = $json->kas_fisik_akhir ?? null;

        if ($kasFisikAkhir === null || $kasFisikAkhir < 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Kas fisik akhir wajib diisi dan tidak boleh negatif'
            ]);
        }

        date_default_timezone_set('Asia/Makassar');

        $totalPenjualan = $this->shiftKasModel->hitungTotalPenjualan($sesiAktif['kode_shift_sesi']);
        $kasSeharusnya  = (float) $sesiAktif['modal_awal'] + $totalPenjualan;
        $selisih        = $kasFisikAkhir - $kasSeharusnya;

        $this->shiftKasModel->update($sesiAktif['kode_shift_sesi'], [
            'jam_tutup'             => date('Y-m-d H:i:s'),
            'total_penjualan_tunai' => $totalPenjualan,
            'kas_fisik_akhir'       => $kasFisikAkhir,
            'selisih'               => $selisih,
            'status'                => 'ditutup',
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Shift berhasil ditutup',
            'data'    => [
                'kode_shift_sesi'        => $sesiAktif['kode_shift_sesi'],
                'modal_awal'             => (float) $sesiAktif['modal_awal'],
                'total_penjualan_tunai'  => $totalPenjualan,
                'kas_seharusnya'         => $kasSeharusnya,
                'kas_fisik_akhir'        => (float) $kasFisikAkhir,
                'selisih'                => $selisih,
                'jam_buka'               => $sesiAktif['jam_buka'],
                'jam_tutup'              => date('Y-m-d H:i:s'),
            ]
        ]);
    }
}