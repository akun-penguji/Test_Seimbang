<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as ModelsPermission;

class Permission extends ModelsPermission
{    
    public function children() {
        return $this->hasMany('app\Models\Permission','parent_id')->orderBy('urut', 'asc');
    }
    
    public function parent() {
        return $this->belongsToOne('app\Models\Permission','parent_id');
    }
}
