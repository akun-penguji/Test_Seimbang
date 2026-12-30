<?php

namespace App\Models\Transaksi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Master\Skpd\Skpd;

class KendalaSolusi extends Model
{
    use HasFactory;

    protected $table = 'transaksi.kendala_solusi_skpd';

    protected $fillable = [
        'tahun',
        'kodeskpd',
        'tanggal_kendala',
        'kendala',
        'tanggal_solusi',
        'solusi',
        'created_by',
        'updated_by'
    ];

    public function skpd()
    {
        return $this->belongsTo(Skpd::class, 'kodeskpd', 'kodeskpd');
    }
}
