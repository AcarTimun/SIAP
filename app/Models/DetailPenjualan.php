<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_sesi', 'id_produk', 'id_user', 'jumlah_terjual', 'nominal_total'])]
class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';

    protected $primaryKey = 'id_detail';

    protected function casts(): array
    {
        return [
            'jumlah_terjual' => 'integer',
            'nominal_total' => 'decimal:2',
        ];
    }

    public function sesiLive(): BelongsTo
    {
        return $this->belongsTo(SesiLive::class, 'id_sesi', 'id_sesi');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
