<?php
namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table      = 'orders';
    protected $primaryKey = 'id';

    // ✅ Tambahkan guest_id agar bisa simpan order untuk guest
    protected $allowedFields = [
        'user_id',        // bisa null untuk guest
        'guest_id',       // guest unik ID
        'customer_name',
        'customer_phone',
        'payment_method',
        'total',
        'status',
        'date',
    ];

    protected $useTimestamps = false;
}
