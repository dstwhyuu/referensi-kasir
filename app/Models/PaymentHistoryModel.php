<?php
namespace App\Models;

use CodeIgniter\Model;

class PaymentHistoryModel extends Model
{
    protected $table = 'payment_histories';
    protected $primaryKey = 'id_history';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_supplier',
        'id_transaksi',
        'id_debt',
        'kode_pembayaran',
        'tanggal_pembayaran',
        'nominal_pembayaran',
        'metode_pembayaran',
        'referensi_pembayaran',
        'keterangan',
        'created_by'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get payment history with supplier info
     */
    public function getHistoryWithSupplier($supplierId = null, $startDate = null, $endDate = null)
    {
        // Cek apakah tabel supplier_transactions ada
        $tables = $this->db->listTables();
        $tableExists = in_array('supplier_transactions', $tables);

        $builder = $this->db->table($this->table . ' ph')
            ->select('ph.*, s.nama_supplier, s.kode_supplier' . ($tableExists ? ', t.kode_transaksi' : ', NULL as kode_transaksi'))
            ->join('suppliers s', 's.id_supplier = ph.id_supplier');

        if ($tableExists) {
            $builder->join('supplier_transactions t', 't.id_transaksi = ph.id_transaksi', 'left');
        }

        if ($supplierId) {
            $builder->where('ph.id_supplier', $supplierId);
        }

        if ($startDate) {
            $builder->where('ph.tanggal_pembayaran >=', $startDate);
        }

        if ($endDate) {
            $builder->where('ph.tanggal_pembayaran <=', $endDate);
        }

        return $builder->orderBy('ph.tanggal_pembayaran', 'DESC')
                      ->get()
                      ->getResultArray();
    }

    /**
     * Get total payments
     */
    public function getTotalPayments($startDate = null, $endDate = null)
    {
        $builder = $this->db->table($this->table)
            ->selectSum('nominal_pembayaran');
        
        if ($startDate) {
            $builder->where('tanggal_pembayaran >=', $startDate);
        }
        
        if ($endDate) {
            $builder->where('tanggal_pembayaran <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result['nominal_pembayaran'] ?? 0;
    }

    /**
     * Get today's payments
     */
    public function getTodayPayments()
    {
        $today = date('Y-m-d');
        return $this->where('tanggal_pembayaran', $today)
                   ->countAllResults();
    }

    /**
     * Get payments by method
     */
    public function getPaymentsByMethod()
    {
        return $this->db->table($this->table)
            ->select('metode_pembayaran, COUNT(*) as total_count, SUM(nominal_pembayaran) as total_amount')
            ->groupBy('metode_pembayaran')
            ->get()
            ->getResultArray();
    }

    /**
     * Generate kode pembayaran
     */
    public function generateKodePembayaran()
    {
        $prefix = 'PAY-';
        $date = date('Ymd');
        $count = $this->like('kode_pembayaran', $prefix . $date)->countAllResults();
        $count++;
        
        return $prefix . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}