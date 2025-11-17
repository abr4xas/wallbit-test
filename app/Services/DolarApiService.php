<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ExchangeRates;
use Illuminate\Support\Facades\Http;

class DolarApiService
{
    public function getExchangeOfficial()
    {
        $response = Http::dolarApi()->get('/oficial')->json();
        $this->updateOrCreateExchange('oficial', $response);
        return $response;
    }

    public function getExchangeCard()
    {
        $response = Http::dolarApi()->get('/tarjeta')->json();
        $this->updateOrCreateExchange('tarjeta', $response);
        return $response;
    }

    public function getExchangeBlue()
    {
        $response = Http::dolarApi()->get('/blue')->json();
        $this->updateOrCreateExchange('blue', $response);
        return $response;
    }

    public function getExchangeBolsa()
    {
        $response = Http::dolarApi()->get('/bolsa')->json();
        $this->updateOrCreateExchange('bolsa', $response);
        return $response;
    }

    public function getExchangeContadoConLiqui()
    {
        $response = Http::dolarApi()->get('/contadoconliqui')->json();
        $this->updateOrCreateExchange('contado-con-liqui', $response);
        return $response;
    }

    /**
     * Get exchange rate by type
     *
     * @param string $type The type of exchange rate (blue, oficial, bolsa, contado-con-liqui, tarjeta)
     * @return array
     */
    public function getExchange(string $type): array
    {
        $endpointMap = [
            'blue' => '/blue',
            'oficial' => '/oficial',
            'bolsa' => '/bolsa',
            'contado-con-liqui' => '/contadoconliqui',
            'tarjeta' => '/tarjeta',
        ];

        if (!isset($endpointMap[$type])) {
            throw new \InvalidArgumentException("Invalid exchange type: {$type}");
        }

        $response = Http::dolarApi()->get($endpointMap[$type])->json();
        $this->updateOrCreateExchange($type, $response);
        return $response;
    }
    /**
     * Update or create the exchange rate
     *
     * @param string $type
     * @param array $data
     * @return void
     */
    protected function updateOrCreateExchange(string $type, array $data)
    {
        $currentRate = $this->rate($data['compra'], $data['venta']);
        $diff = $this->calculateDiffPercentage($type, $currentRate);

        return ExchangeRates::query()->updateOrCreate(
            [
                'type' => $type,
                'buy' => $data['compra'],
                'sell' => $data['venta'],
            ],
            [
                'buy' => $data['compra'],
                'sell' => $data['venta'],
                'rate' => $currentRate,
                'diff' => $diff,
                'last_updated_at' => $data['fechaActualizacion'],
            ]
        );
    }

    /**
     * Calculate the percentage difference vs the official dollar rate
     *
     * @param string $type
     * @param float $currentRate
     * @return float rounded to 2 decimal places
     */
    private function calculateDiffPercentage(string $type, float $currentRate): float
    {
        // Si es el dólar oficial, la diferencia es 0
        if ($type === 'oficial') {
            return 0.0;
        }

        // Obtener el rate del dólar oficial desde la base de datos
        $officialRate = ExchangeRates::query()
            ->where('type', 'oficial')
            ->value('rate');

        // Si no existe el dólar oficial en la base de datos, retornar 0
        if (!$officialRate || $officialRate == 0) {
            return 0.0;
        }

        // Calcular la diferencia porcentual: ((actual - oficial) / oficial) * 100
        $diff = (($currentRate - $officialRate) / $officialRate) * 100;

        return round($diff, 2);
    }

    /**
     * Calculate the rate of the exchange
     * @param float $buy
     * @param float $sell
     * @return float rounded to 2 decimal places
     */
    private function rate($buy, $sell): float
    {
        return round(($buy + $sell) / 2, 2);
    }
}
