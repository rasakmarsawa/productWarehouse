<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransaction extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'idempotency_key',
        'item_id',
        'user_id',
        'type',
        'transaction_date',
        'quantity',
        'party_name',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'created_at' => 'datetime',
        'transaction_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::updating(function () {
            throw new \LogicException('Riwayat transaksi stok bersifat immutable dan tidak dapat diubah.');
        });

        static::deleting(function () {
            throw new \LogicException('Riwayat transaksi stok bersifat immutable dan tidak dapat dihapus.');
        });
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isIncoming(): bool
    {
        return TransactionType::from($this->type)->isIncoming();
    }

    public function label(): string
    {
        return TransactionType::from($this->type)->label();
    }

    public function badgeColor(): string
    {
        return TransactionType::from($this->type)->badgeColor();
    }
}
