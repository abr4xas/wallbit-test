<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExchangeRates extends Model
{

    use HasFactory;

    protected $table = 'exchange_rates';

    protected $fillable = ['type', 'buy', 'sell', 'rate', 'diff', 'last_updated_at'];

    public $timestamps = false;

    protected $casts = [
        'buy' => 'float',
        'sell' => 'float',
        'rate' => 'float',
        'diff' => 'float',
        'last_updated_at' => 'datetime',
    ];
}
