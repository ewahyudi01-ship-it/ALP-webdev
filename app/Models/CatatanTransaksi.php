<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanTransaksi extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'nominal_bayar',
        'tanggal_transaksi',
        'catatan',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
