<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'position',
        'company',
        'start_year',
        'end_year',
        'description',
    ];

    protected static function booted()
    {
        static::saved(fn () => Cache::forget('portfolio.experiences'));
        static::deleted(fn () => Cache::forget('portfolio.experiences'));
    }
}
