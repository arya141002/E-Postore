<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'invoice_number',
        'sale_date',
        'user_id',
        'member_id',
        'total_amount',
        'manual_discount',
        'points_redeemed',
        'point_discount_amount',
        'points_earned',
        'paid_amount',
        'change_amount',
        'payment_method'
    ];

    // Relasi Kasir
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi Member (opsional)
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
