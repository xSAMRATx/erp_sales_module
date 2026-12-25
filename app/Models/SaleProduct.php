<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleProduct extends Model
{
    use HasFactory;

    protected $table = 'sale_product';

    protected $fillable = ['sale_id', 'product_id', 'quantity', 'discount_percentage', 'unit_price'];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'discount_percentage' => 'decimal:2',
            'unit_price' => 'decimal:2',
        ];
    }

    public function getLineTotalAttribute(): float
    {
        return round($this->unit_price * $this->quantity * (1 - $this->discount_percentage / 100), 2);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
