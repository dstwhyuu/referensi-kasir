<?php

namespace App\Models;

use CodeIgniter\Model;

class ShiftKasModel extends Model
{
    protected $table = 'tbshiftkas';
    protected $primaryKey = 'kode_shift_sesi';
    protected $allowedFields = [
        'kode_shift_sesi', 'kode_kasir', 'shift', 'tanggal',
        'modal_awal', 'jam_buka', 'jam_tutup',
        'total_penjualan_tunai', 'kas_fisik_akhir', 'selisih', 'status'
    ];
    protected $useTimestamps = false;

    // Sesi yang masih aktif (belum ditutup) milik satu kasir. Null kalau belum buka shift sama sekali.
    public function getAktifByKasir($kodeKasir)
    {
        return $this->where('kode_kasir', $kodeKasir)
                    ->where('status', 'aktif')
                    ->orderBy('jam_buka', 'DESC')
                    ->first();
    }

    // Total penjualan TUNAI yang menempel ke satu sesi shift tertentu.
    // (Semua transaksi sekarang tunai, jadi ini = total semua transaksi di sesi itu)
    public function hitungTotalPenjualan($kodeShiftSesi)
    {
        $db = \Config\Database::connect();
        $row = $db->table('tbtransaksi')
                  ->selectSum('total')
                  ->where('kode_shift_sesi', $kodeShiftSesi)
                  ->get()
                  ->getRow();

        return $row && $row->total !== null ? (float) $row->total : 0.0;
    }
}