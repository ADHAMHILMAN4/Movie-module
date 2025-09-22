<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class movieModel extends Model
{
    use HasFactory;
    public $incrementing = false;
    protected $table = 'movie_tickets';
    protected $keyType = 'string';

    protected $fillable = ['title', 'units', 'screen_start', 'screen_end'];

        protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }
}
