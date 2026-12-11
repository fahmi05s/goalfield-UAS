<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'field_id',
        'date',
        'start_time',
        'end_time',
        'price',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class);
    }
}