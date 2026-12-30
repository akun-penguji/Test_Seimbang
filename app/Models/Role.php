<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    
    protected $table = 'public.roles'; 

    protected $guarded = ['id'];

    public function permissions()
    {
        return $this->belongsToMany(
            Permission::class,
            'public.role_has_permissions',
            'role_id',
            'permission_id'
        );
    }
}
