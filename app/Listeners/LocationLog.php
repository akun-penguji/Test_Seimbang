<?php

namespace App\Listeners;

use App\Models\LoginLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;

class LocationLog
{
    /**
     * Handle the event.
     */
    public function handle(Login $event)
    {
        try {
            $user = $event->user;
            $ipAddress = request()->ip();
            $locationData = geoip($ipAddress);

            LoginLog::create([
                'user_id'   => $user->id,
                'ip_address'=> $ipAddress,
                'city'      => $locationData->city ?? null,
                'region'    => $locationData->state_prov ?? null,
                'country'   => $locationData->country_name ?? null,
                'latitude'  => $locationData->latitude ?? null,
                'longitude' => $locationData->longitude ?? null,
                'user_agent'=> request()->userAgent(),
                'payload'   => json_encode($locationData->toArray())
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal mencatat lokasi login: " . $e->getMessage());
        }
    }
}
