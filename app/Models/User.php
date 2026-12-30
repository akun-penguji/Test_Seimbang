<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $table = 'public.users';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $guarded = ['id'];

    protected static $logName = 'user';

    protected static $logAttributes = [
        'username', 
        'email', 
        'nama', 
        'nip', 
        'phone', 
        'whatsapp', 
        'jabatan', 
        'golongan', 
        'nik'
    ];

    public function getDescriptionForEvent(string $eventName): string
    {
        return $this->nama . " ( {$eventName} oleh ". Auth::user()->roles->pluck('uraian')[0] ." : " . Auth::user()->nama . " )";
    }

    public function tapActivity(Activity $activity, string $eventName)
    {
        $activity->ip = get_visitor_IP();
        $activity->user_agent = request()->userAgent();;
    }

    protected static $logOnlyDirty = true;

    protected static $submitEmptyLogs = false;
}
