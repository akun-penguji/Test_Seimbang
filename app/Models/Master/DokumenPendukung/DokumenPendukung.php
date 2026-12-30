<?php

namespace App\Models\Master\DokumenPendukung;

use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class DokumenPendukung extends Authenticatable
{
    use SoftDeletes;

    protected $table = 'master.dokumen_pendukung';

    protected $guarded = ['id'];

    protected static $logName = 'Master Dokumen Pendukung';

    protected static $logAttributes = [
        'nama_dokumen', 
        'is_aktif'
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return $this->nama_dokumen . " ( {$eventName} oleh ". Auth::user()->roles->pluck('uraian')[0] ." : " . Auth::user()->nama . " )";
    }

    public function tapActivity(Activity $activity, string $eventName)
    {
        $activity->ip = get_visitor_IP();
        $activity->user_agent = request()->userAgent();;
    }

    protected static $logOnlyDirty = true;

    protected static $submitEmptyLogs = false;
}
