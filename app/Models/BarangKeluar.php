<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $barang_id
 * @property int $teknisi_id
 * @property int $jumlah
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon $tanggal_keluar
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Barang $barang
 * @property-read User $teknisi
 */
class BarangKeluar extends Model
{
    protected $fillable = [
        'barang_id',
        'teknisi_id',
        'jumlah',
        'keterangan',
        'tanggal_keluar',
    ];

    protected $casts = [
        'tanggal_keluar' => 'datetime',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }
}
