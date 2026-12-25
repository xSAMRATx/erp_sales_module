<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sku', 'price', 'stock'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'stock' => 'integer'];
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= config('erp.low_stock_threshold');
    }

    public function sales(): BelongsToMany
    {
        return $this->belongsToMany(Sale::class, 'sale_product')
            ->withPivot('quantity', 'discount_percentage', 'unit_price')
            ->withTimestamps();
    }

    public function saleProducts(): HasMany
    {
        return $this->hasMany(SaleProduct::class);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when($search, fn (Builder $q) => $q->where(
            fn (Builder $q) => $q->whereLike('name', "%{$search}%")
                ->orWhereLike('sku', "%{$search}%")
        ));
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->where('stock', '<=', config('erp.low_stock_threshold'));
    }
}
