<?php

namespace App\Models\Master\ApiAccess;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiAccess extends Model
{
    use HasFactory;

    protected $table = 'public.api_access';
}
