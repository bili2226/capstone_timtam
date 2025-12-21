<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Sparepart;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'sparepart_id',
        'type',
        'quantity',
        'date',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }
}
