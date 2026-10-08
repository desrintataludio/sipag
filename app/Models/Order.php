<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'user_id',
    'courier_id',
    'accepted_at',
    'status',
    'payment_method',
    'payment_status',
    'total',
    'delivery_address',
    'phone',
    'notes',
])]
class Order extends Model
{
    public const STATUS_MENUNGGU = 'menunggu_persetujuan';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DIPROSES = 'diproses';

    public const STATUS_SIAP_DIANTAR = 'siap_diantar';

    public const STATUS_DALAM_PERJALANAN = 'dalam_perjalanan';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DITOLAK = 'ditolak';

    public const PAYMENT_COD = 'cod';

    public const PAYMENT_TRANSFER = 'transfer';

    public const PAYMENT_UNPAID = 'belum_dibayar';

    public const PAYMENT_PAID = 'lunas';

    /**
     * Status berurutan untuk timeline (tanpa ditolak).
     *
     * @return list<string>
     */
    public static function flow(): array
    {
        return [
            self::STATUS_MENUNGGU,
            self::STATUS_DISETUJUI,
            self::STATUS_DIPROSES,
            self::STATUS_SIAP_DIANTAR,
            self::STATUS_DALAM_PERJALANAN,
            self::STATUS_SELESAI,
        ];
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_MENUNGGU => 'Menunggu Persetujuan',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SIAP_DIANTAR => 'Siap Diantar',
            self::STATUS_DALAM_PERJALANAN => 'Dalam Perjalanan',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DITOLAK => 'Ditolak',
        ];
    }

    public function statusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function paymentMethodLabel(): string
    {
        return $this->payment_method === self::PAYMENT_TRANSFER ? 'Transfer Bank' : 'COD (Bayar di Tempat)';
    }

    public function paymentStatusLabel(): string
    {
        return $this->payment_status === self::PAYMENT_PAID ? 'Lunas' : 'Belum Dibayar';
    }

    public function isFinished(): bool
    {
        return in_array($this->status, [self::STATUS_SELESAI, self::STATUS_DITOLAK], true);
    }
}
