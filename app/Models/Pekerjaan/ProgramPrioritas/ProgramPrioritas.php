<?php

namespace App\Models\Pekerjaan\ProgramPrioritas;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProgramPrioritas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master.program_prioritas_daerah';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];

    protected static $logName = 'Program Prioritas';

    protected static $logAttributes = [
        'tahun',
        'uraian', 
        'created_at', 
        'created_by', 
        'updated_at', 
        'updated_by', 
        'deleted_at', 
        'deleted_by', 
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return $this->uraian . " ( {$eventName} oleh ". Auth::user()->roles->pluck('uraian')[0] ." : " . Auth::user()->nama . " )";
    }

    public function tapActivity(Activity $activity, string $eventName)
    {
        $activity->ip = get_visitor_IP();
        $activity->user_agent = request()->userAgent();;
    }

    protected static $logOnlyDirty = true;

    protected static $submitEmptyLogs = false;
}
