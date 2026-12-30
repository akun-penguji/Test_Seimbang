<?php

namespace App\Models\Master\Sumberdana;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sumberdana extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master.sumberdana';

    protected $primaryKey = 'kodesumberdana';

    protected $guarded = ['kodesumberdana'];

    protected static $logName = 'Master Sumber Dana';

    protected static $logAttributes = [
        'kodedana', 
        'uraisumbedana', 
        'set_input'
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return $this->uraisumberdana . " ( {$eventName} oleh ". Auth::user()->roles->pluck('uraian')[0] ." : " . Auth::user()->nama . " )";
    }

    public function tapActivity(Activity $activity, string $eventName)
    {
        $activity->ip = get_visitor_IP();
        $activity->user_agent = request()->userAgent();;
    }

    protected static $logOnlyDirty = true;

    protected static $submitEmptyLogs = false;
}
