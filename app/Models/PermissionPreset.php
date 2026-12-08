<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionPreset extends Model
{
    protected $fillable = ['name', 'permission_ids'];

    protected $casts = ['permission_ids' => 'array'];
}
