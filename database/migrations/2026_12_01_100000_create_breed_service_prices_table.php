<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('breed_service_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('breed_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('groomer_level', 24);
            $table->decimal('price', 10, 2);
            $table->timestamps();
            $table->unique(['breed_id', 'service_id', 'groomer_level'], 'breed_service_price_level_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('breed_service_prices');
    }
};
