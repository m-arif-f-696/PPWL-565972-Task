<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'level',
    ];

    protected static function booted()
    {
        static::saved(fn () => Cache::forget('portfolio.skills'));
        static::deleted(fn () => Cache::forget('portfolio.skills'));
    }
}
