<?php

namespace App\Models\Pekerjaan\PaketPekerjaan;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaketPekerjaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transaksi.pekerjaan';

    protected $guarded = ['kodepekerjaan'];

}
