<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'unit', 'min_stock', 'current_stock'];

    protected $attributes = [
        'min_stock' => 0,
        'current_stock' => 0,
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class, 'item_id')->orderBy('transaction_date', 'asc')->orderBy('created_at', 'asc')->orderBy('id', 'asc');
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('current_stock', '<=', 'min_stock');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('current_stock', 0);
    }
}
