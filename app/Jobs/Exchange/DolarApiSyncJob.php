<?php

declare(strict_types=1);

namespace App\Jobs\Exchange;

use App\Services\DolarApiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class DolarApiSyncJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly string $type
    ) {}

    /**
     * Execute the job.
     */
    public function handle(DolarApiService $dolarApiService): mixed
    {
        return $dolarApiService->getExchange($this->type);
    }
}
