<?php

namespace App\Models\Pekerjaan\PaketPekerjaan;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaketPelaksanaan extends Model
{
    use HasFactory;

    protected $table = 'transaksi.pekerjaan_pelaksanaan';

    protected $fillable = [];

}
