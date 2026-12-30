<?php

namespace App\Models\Master\Skpd;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;

class Skpd extends Model
{
    
    protected $table = 'master.skpd'; 

    protected $primaryKey = null;

    public $timestamps = false;

    protected $primaryKeys = ['tahun', 'kodeskpd'];

    protected $fillable = [
        'kodeskpd',
        'uraiskpd',
        'singkat',
        'kepala_nama',
        'kepala_nip',
        'kepala_jabatan',
        'kepala_pangkat',
        'kodesatker',
        'k_asisten',
        'sp2d_manual',
    ];

    protected function setKeysForSaveQuery($query)
    {
        foreach ($this->primaryKeys as $key) {
            $query->where($key, '=', $this->getAttribute($key));
        }

        return $query;
    }

    public function getIncrementing()
    {
        return false;
    }

    public function getKeyType()
    {
        return 'string';
    }
}
