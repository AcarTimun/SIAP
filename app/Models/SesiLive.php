<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tanggal', 'urutan_sesi', 'jam_mulai', 'jam_selesai', 'status', 'total_penjualan'])]
class SesiLive extends Model
{
    protected $table = 'sesi_live';

    protected $primaryKey = 'id_sesi';

    protected function casts(): array
    {
        return [
            'urutan_sesi' => 'integer',
            'total_penjualan' => 'decimal:2',
        ];
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'id_sesi', 'id_sesi');
    }
}
