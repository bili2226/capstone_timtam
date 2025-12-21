<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    protected $fillable = [
        'part_number',
        'name',
        'category',
        'stock',
        'unit',
        'min_stock',
        'location',
        'price',
        'supplier',
        'qr_image',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
