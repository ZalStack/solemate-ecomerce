<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'reference', 'total_amount', 'original_amount', 'shipping_address',
        'customer_name', 'customer_email', 'customer_phone', 'tracking_number',
        'status', 'payment_type', 'paid_at', 'promo_code_id', 'discount_amount'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class);
    }

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function addLog($action, $description = null, $data = null)
    {
        return $this->transactionLogs()->create([
            'action' => $action,
            'description' => $description,
            'data' => $data
        ]);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'paid' => 'bg-green-100 text-green-800',
            'shipped' => 'bg-blue-100 text-blue-800',
            'done' => 'bg-gray-100 text-gray-800',
            'failed' => 'bg-red-100 text-red-800',
            'expired' => 'bg-red-100 text-red-800'
        ];

        return $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
}
