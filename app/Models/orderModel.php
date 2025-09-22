<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orderModel extends Model
{
    protected $table = 'ticket_orders'; // 👈 force correct table

    protected $fillable = ['customer_name', 'movie_ticket_id', 'no_of_ticket'];

    public $incrementing = false;
    protected $keyType = 'string';

    public function movie()
    {
        return $this->belongsTo(movieModel::class, 'movie_ticket_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }
    public function movieTicket()
    {
        return $this->belongsTo(movieModel::class, 'movie_ticket_id');
    }


}
