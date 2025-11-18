<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exchange_rates', function (Blueprint $table): void {
            $table->id();
            $table->string('type');
            $table->decimal('buy', 10, 2)->default(0);
            $table->decimal('sell', 10, 2)->default(0);
            $table->decimal('rate', 10, 2)->default(0);
            $table->decimal('diff', 10, 2)->default(0);
            $table->timestamp('last_updated_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
