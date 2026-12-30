<?php

namespace App\Models\Utility;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogTandaTanganDigital extends Model
{
    use HasFactory;

    protected $table = 'e_sign.log_error';

    protected $guarded = ['id'];

}
