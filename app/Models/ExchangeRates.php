<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ExchangeRates extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'exchange_rates';

    protected $fillable = ['type', 'buy', 'sell', 'rate', 'diff', 'last_updated_at'];

    protected function casts(): array
    {
        return [
            'buy' => 'float',
            'sell' => 'float',
            'rate' => 'float',
            'diff' => 'float',
            'last_updated_at' => 'datetime',
        ];
    }
}
