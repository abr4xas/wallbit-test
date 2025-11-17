<?php

declare(strict_types=1);

namespace App\Console\Commands\Exchange;

use Illuminate\Console\Command;
use App\Services\DolarApiService;
use App\Models\ExchangeRates;

class DolarApiCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:dolar-api
                        {--type= : The type of the exchange rates to sync}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync the exchange rates from the DolarApi';

    /**
     * Execute the console command.
     */
    public function handle(DolarApiService $dolarApiService)
    {
        $type = $this->option('type');

        $validTypes = ['blue', 'oficial', 'bolsa', 'contado-con-liqui', 'tarjeta'];

        if ($type === 'all' || $type === null) {
            // Sincronizar todos los tipos (primero el oficial para que el diff funcione correctamente)
            $typesToSync = ['oficial', 'blue', 'bolsa', 'contado-con-liqui', 'tarjeta'];

            foreach ($typesToSync as $exchangeType) {
                try {
                    $dolarApiService->getExchange($exchangeType);
                } catch (\Exception $e) {
                    $this->warn("Error syncing {$exchangeType}: " . $e->getMessage());
                }
            }

            // Obtener los datos de la base de datos
            $rates = ExchangeRates::query()
                ->whereIn('type', $validTypes)
                ->orderBy('type')
                ->get()
                ->map(function ($rate) {
                    return [
                        'type' => $rate->type,
                        'buy' => round((float) $rate->buy, 2),
                        'sell' => round((float) $rate->sell, 2),
                        'rate' => round((float) $rate->rate, 2),
                        'diff' => round((float) $rate->diff, 2),
                    ];
                })
                ->toArray();

            $average = $this->calculateAverage($rates);

            $response = [
                'rates' => $rates,
                'average' => $average,
            ];

            $this->line(json_encode($response, JSON_PRETTY_PRINT));

            return Command::SUCCESS;
        }

        if (!in_array($type, $validTypes, true)) {
            $this->error('Please provide a valid type');
            return Command::FAILURE;
        }

        // Sincronizar el tipo específico
        try {
            $dolarApiService->getExchange($type);
        } catch (\Exception $e) {
            $this->error('Error syncing exchange rate: ' . $e->getMessage());
            return Command::FAILURE;
        }

        // Obtener el dato de la base de datos
        $rate = ExchangeRates::query()
            ->where('type', $type)
            ->first();

        if (!$rate) {
            $this->error('Exchange rate not found');
            return Command::FAILURE;
        }

        $rates = [[
            'type' => $rate->type,
            'buy' => round((float) $rate->buy, 2),
            'sell' => round((float) $rate->sell, 2),
            'rate' => round((float) $rate->rate, 2),
            'diff' => round((float) $rate->diff, 2),
        ]];

        $average = $this->calculateAverage($rates);

        $response = [
            'rates' => $rates,
            'average' => $average,
        ];

        $this->line(json_encode($response, JSON_PRETTY_PRINT));

        return Command::SUCCESS;
    }

    /**
     * Calculate the average of rates
     *
     * @param array $rates
     * @return float
     */
    private function calculateAverage(array $rates): float
    {
        if (empty($rates)) {
            return 0.0;
        }

        $sum = array_sum(array_column($rates, 'rate'));
        $count = count($rates);

        return round($sum / $count, 2);
    }
}
