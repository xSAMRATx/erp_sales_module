<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['customer_id', 'sale_date', 'total_amount'];

    protected function casts(): array
    {
        return ['sale_date' => 'date', 'total_amount' => 'decimal:2'];
    }

    public function getInvoiceNumberAttribute(): string
    {
        return 'INV-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'sale_product')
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
            fn (Builder $q) => $q->where('id', $search)
                ->orWhereHas('customer', fn (Builder $q) => $q->whereLike('name', "%{$search}%"))
                ->orWhereHas('products', fn (Builder $q) => $q->whereLike('products.name', "%{$search}%"))
        ));
    }
}
