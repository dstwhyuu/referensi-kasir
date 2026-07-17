<?php
namespace App\Models;

use CodeIgniter\Model;

class SupplierOrderModel extends Model
{
    protected $table = 'supplier_orders';
    protected $primaryKey = 'id_order';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'kode_pesanan', 'id_supplier', 'tanggal_pesan', 'estimasi_tiba',
        'status_pesanan', 'catatan', 'total_pesanan', 'created_by', 'updated_by'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Generate kode pesanan otomatis
    public function generateKodePesanan()
    {
        $prefix = 'PO-' . date('Ymd');
        $lastOrder = $this->where('kode_pesanan LIKE', $prefix . '%')
                         ->orderBy('id_order', 'DESC')
                         ->first();
        
        if ($lastOrder) {
            $lastNumber = intval(substr($lastOrder['kode_pesanan'], -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return $prefix . '-' . $newNumber;
    }

    // Get pesanan dengan detail supplier
    public function getOrdersWithSupplier($status = null)
    {
        $builder = $this->db->table('supplier_orders so');
        $builder->select('so.*, s.nama_supplier, s.nama_perusahaan, s.telepon');
        $builder->join('suppliers s', 's.id_supplier = so.id_supplier');
        
        if ($status) {
            if (is_array($status)) {
                $builder->whereIn('so.status_pesanan', $status);
            } else {
                $builder->where('so.status_pesanan', $status);
            }
        }
        
        $builder->orderBy('so.created_at', 'DESC');
        return $builder->get()->getResultArray();
    }

    // Get detail pesanan by ID
    public function getOrderDetail($idOrder)
    {
        $builder = $this->db->table('supplier_orders so');
        $builder->select('so.*, s.nama_supplier, s.nama_perusahaan, s.telepon, s.alamat');
        $builder->join('suppliers s', 's.id_supplier = so.id_supplier');
        $builder->where('so.id_order', $idOrder);
        
        return $builder->get()->getRowArray();
    }

    // Get pesanan berdasarkan status
    public function getOrdersByStatus($status)
    {
        return $this->where('status_pesanan', $status)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get pesanan yang perlu di-ACC (pending, ordered, partial)
    public function getOrdersNeedAcc()
    {
        return $this->whereIn('status_pesanan', ['pending', 'ordered', 'partial'])
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Update status pesanan
    public function updateOrderStatus($idOrder, $status)
    {
        return $this->update($idOrder, [
            'status_pesanan' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    // Get total nilai pesanan per supplier
    public function getTotalBySupplier($idSupplier, $startDate = null, $endDate = null)
    {
        $builder = $this->db->table('supplier_orders');
        $builder->selectSum('total_pesanan', 'total_nilai');
        $builder->where('id_supplier', $idSupplier);
        
        if ($startDate) {
            $builder->where('tanggal_pesan >=', $startDate);
        }
        
        if ($endDate) {
            $builder->where('tanggal_pesan <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result['total_nilai'] ?? 0;
    }

    // Get statistik pesanan
    public function getOrderStats($startDate = null, $endDate = null)
    {
        $builder = $this->db->table('supplier_orders');
        $builder->select('
            COUNT(*) as total_orders,
            SUM(total_pesanan) as total_value,
            SUM(CASE WHEN status_pesanan = "pending" THEN 1 ELSE 0 END) as pending_orders,
            SUM(CASE WHEN status_pesanan = "ordered" THEN 1 ELSE 0 END) as ordered_orders,
            SUM(CASE WHEN status_pesanan = "partial" THEN 1 ELSE 0 END) as partial_orders,
            SUM(CASE WHEN status_pesanan = "completed" THEN 1 ELSE 0 END) as completed_orders,
            SUM(CASE WHEN status_pesanan = "cancelled" THEN 1 ELSE 0 END) as cancelled_orders
        ');
        
        if ($startDate) {
            $builder->where('tanggal_pesan >=', $startDate);
        }
        
        if ($endDate) {
            $builder->where('tanggal_pesan <=', $endDate);
        }
        
        return $builder->get()->getRowArray();
    }

    // Cari pesanan berdasarkan keyword
    public function searchOrders($keyword)
    {
        $builder = $this->db->table('supplier_orders so');
        $builder->select('so.*, s.nama_supplier, s.nama_perusahaan');
        $builder->join('suppliers s', 's.id_supplier = so.id_supplier');
        $builder->groupStart()
                ->like('so.kode_pesanan', $keyword)
                ->orLike('s.nama_supplier', $keyword)
                ->orLike('s.nama_perusahaan', $keyword)
                ->groupEnd();
        $builder->orderBy('so.created_at', 'DESC');
        
        return $builder->get()->getResultArray();
    }
}