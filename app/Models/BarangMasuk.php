<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $barang_id
 * @property int $user_id
 * @property int $jumlah
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon $tanggal_masuk
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Barang $barang
 * @property-read User $user
 */
class BarangMasuk extends Model
{
    protected $fillable = [
        'barang_id',
        'user_id',
        'jumlah',
        'keterangan',
        'tanggal_masuk',
        'is_damaged',
    ];

    protected $casts = [
        'tanggal_masuk' => 'datetime',
        'is_damaged' => 'boolean',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
