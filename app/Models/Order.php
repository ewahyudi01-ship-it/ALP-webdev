<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'tanggal_order',
        'ongkir',
        'discount_amount',
        'total_harga',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function catatanTransaksi()
    {
        return $this->hasOne(CatatanTransaksi::class);
    }
}
