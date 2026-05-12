<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BinaryTrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'amount', 'direction', 'open_price', 'close_price',
        'profit', 'duration', 'result', 'opened_at', 'closes_at', 'closed_at', 'symbol',
    ];

    protected $casts = [
        'opened_at'  => 'datetime',
        'closes_at'  => 'datetime',
        'closed_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isOpen(): bool
    {
        return $this->result === 'open';
    }
}
