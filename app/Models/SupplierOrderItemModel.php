<?php
namespace App\Models;

use CodeIgniter\Model;

class SupplierOrderItemModel extends Model
{
    protected $table = 'supplier_order_items';
    protected $primaryKey = 'id_item';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_order', 'kode_produk', 'quantity', 'harga_satuan',
        'subtotal', 'quantity_diterima'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Get items dengan detail produk
    public function getItemsWithProduct($orderId)
    {
        $builder = $this->db->table('supplier_order_items soi');
        $builder->select('soi.*, p.nama_produk, p.kode_produk, p.stok, p.harga_beli');
        $builder->join('tbproduk p', 'p.kode_produk = soi.kode_produk');
        $builder->where('soi.id_order', $orderId);
        
        return $builder->get()->getResultArray();
    }

    // Update received quantity dan update stok produk
    public function receiveItems($orderId, $items)
    {
        $this->db->transStart();
        
        foreach ($items as $itemId => $data) {
            // Update received quantity
            $this->update($itemId, [
                'quantity_diterima' => $data['received']
            ]);
            
            // Update stok produk
            $item = $this->find($itemId);
            if ($item && $data['received'] > 0) {
                // PAKAI ProdukModel yang sudah ada
                $produkModel = new \App\Models\ProdukModel();
                $produk = $produkModel->find($item['kode_produk']);
                
                if ($produk) {
                    $newStock = $produk['stok'] + $data['received'];
                    $produkModel->update($item['kode_produk'], ['stok' => $newStock]);
                }
            }
        }
        
        $this->db->transComplete();
        return $this->db->transStatus();
    }

    // Hitung total pesanan
    public function calculateOrderTotal($orderId)
    {
        $builder = $this->db->table('supplier_order_items');
        $builder->selectSum('subtotal', 'total');
        $builder->where('id_order', $orderId);
        
        $result = $builder->get()->getRowArray();
        return $result['total'] ?? 0;
    }

    // Get jumlah item yang sudah diterima
    public function getTotalReceived($orderId)
    {
        $builder = $this->db->table('supplier_order_items');
        $builder->selectSum('quantity_diterima', 'total_diterima');
        $builder->where('id_order', $orderId);
        
        $result = $builder->get()->getRowArray();
        return $result['total_diterima'] ?? 0;
    }

    // Get jumlah item yang dipesan
    public function getTotalOrdered($orderId)
    {
        $builder = $this->db->table('supplier_order_items');
        $builder->selectSum('quantity', 'total_dipesan');
        $builder->where('id_order', $orderId);
        
        $result = $builder->get()->getRowArray();
        return $result['total_dipesan'] ?? 0;
    }

    // Cek apakah semua item sudah diterima
    public function isAllItemsReceived($orderId)
    {
        $totalOrdered = $this->getTotalOrdered($orderId);
        $totalReceived = $this->getTotalReceived($orderId);
        
        return $totalOrdered > 0 && $totalOrdered == $totalReceived;
    }

    // Get item by order_id dan kode_produk
    public function getItemByOrderAndProduct($orderId, $kodeProduk)
    {
        return $this->where('id_order', $orderId)
                    ->where('kode_produk', $kodeProduk)
                    ->first();
    }

    // Get items yang belum lengkap diterima
    public function getItemsIncomplete($orderId)
    {
        return $this->where('id_order', $orderId)
                    ->where('quantity_diterima < quantity')
                    ->findAll();
    }

    // Get statistik penerimaan
    public function getReceiptStats($orderId)
    {
        $builder = $this->db->table('supplier_order_items');
        $builder->select('
            COUNT(*) as total_items,
            SUM(quantity) as total_ordered,
            SUM(quantity_diterima) as total_received,
            SUM(CASE WHEN quantity_diterima = quantity THEN 1 ELSE 0 END) as items_completed,
            SUM(CASE WHEN quantity_diterima > 0 AND quantity_diterima < quantity THEN 1 ELSE 0 END) as items_partial,
            SUM(CASE WHEN quantity_diterima = 0 THEN 1 ELSE 0 END) as items_pending
        ');
        $builder->where('id_order', $orderId);
        
        return $builder->get()->getRowArray();
    }
}