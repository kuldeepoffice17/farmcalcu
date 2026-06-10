<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'farmer_name',
        'fathers_name',
        'time_hours',
        'tool',
        'rate_per_hour',
        'total_payment'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}