<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Nasabah;

class Setoran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nasabah_id',
        'tanggal',
        'jenis',
        'satuan',
        'harga_per_satuan',
        'jumlah',
        'saldo',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class);
    }
}
