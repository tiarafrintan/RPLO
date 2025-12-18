<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Setoran;

class Nasabah extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'status',
        'gender',
        'tanggal_lahir',
        'tanggal_daftar',
    ];

    public function setorans(): HasMany
    {
        return $this->hasMany(Setoran::class);
    }
}
