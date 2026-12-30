<?php

namespace App\Support;

use App\Models\Master\Skpd\Skpd;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Support
{
    public static function skpd()
    {
        $tahun = Session::get('tahun');
        $user = Auth::user();

        $role = $user->roles()->first();

        if (!$role || !isset($role->skpd)) {
            return collect(); 
        }

        $query = Skpd::from('skpd')
            ->select('skpd.id', 'skpd.tahun', 'skpd.kodeskpd', 'skpd.uraiskpd')
            ->join('public.userskpd as u', function ($join) {
                $join->on('skpd.kodeskpd', '=', 'u.kodeskpd');
                $join->on('skpd.tahun', '=', 'u.tahun');
            })
            ->where('skpd.is_show', true)
            ->where('skpd.tahun', $tahun);

        switch ($role->skpd) {
            case 'one':
            case 'arranged':
                $query->where('u.iduser', $user->id);
                break;

            case 'all':

                break;

            default:
                return collect();
        }

        return $query->get();
    }
}
