<?php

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
        Schema::create('fuel_filling', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->bigInteger('starting_km');
            $table->bigInteger('ending_km');
            $table->bigInteger('miles_traveled')->nullable(); // calculated field
            $table->decimal('price_per_liter', 10, 2);
            $table->decimal('fuel_liters', 10, 2)->nullable(); // calculated field
            $table->decimal('total_cost', 10, 2)->nullable(); // calculated field
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_filling');
    }
};
