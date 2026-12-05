<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shade extends Model
{
    use SoftDeletes;

    protected $table = 'colors';

    protected $fillable = ['code'];

    public static function options(): array
    {
        return static::query()->orderBy('code')->distinct()->pluck('code')->all();
    }
}
