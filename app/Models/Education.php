<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Education extends Model
{
    use HasFactory;

    protected $table = 'educations';

    protected $fillable = [
        'degree',
        'institution',
        'start_year',
        'end_year',
        'gpa',
    ];

    protected static function booted()
    {
        static::saved(fn () => Cache::forget('portfolio.educations'));
        static::deleted(fn () => Cache::forget('portfolio.educations'));
    }
}
