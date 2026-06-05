<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'type', 'value', 'min_purchase', 'max_discount',
                           'valid_from', 'valid_until', 'usage_limit', 'used_count', 'is_active', 'product_id'];

    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean'
    ];

    public function usages()
    {
        return $this->hasMany(PromoUsage::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function isValid()
    {
        $now = Carbon::now();
        return $this->is_active &&
               $now->between($this->valid_from, $this->valid_until) &&
               (!$this->usage_limit || $this->used_count < $this->usage_limit);
    }

    public function calculateDiscount($total)
    {
        if ($total < $this->min_purchase) {
            return 0;
        }

        $discount = $this->type === 'percentage'
            ? $total * $this->value / 100
            : $this->value;

        if ($this->max_discount && $discount > $this->max_discount) {
            $discount = $this->max_discount;
        }

        return $discount;
    }
}
