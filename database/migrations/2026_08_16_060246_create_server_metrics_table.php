<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('server_metrics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('server_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('cpu_percent', 5, 2);
            $table->decimal('memory_percent', 5, 2);
            $table->decimal('disk_percent', 5, 2);
            $table->decimal('load_1m', 8, 2)->nullable();

            $table->timestamp('recorded_at');

            $table->timestamps();

            $table->index(['server_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_metrics');
    }
};
