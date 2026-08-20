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
        Schema::create('estimations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('car_model_id')->constrained()->cascadeOnDelete();
            $table->integer('year');
            $table->integer('mileage');
            $table->string('transmission');
            $table->string('color');
            $table->string('body_type');
            $table->integer('engine_capacity');
            $table->string('region');
            $table->string('fuel_type');
            $table->string('variant');
            $table->bigInteger('margin_target');
            $table->bigInteger('repair_cost');
            $table->bigInteger('predicted_price')->nullable();
            $table->bigInteger('max_buy_price')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estimations');
    }
};
