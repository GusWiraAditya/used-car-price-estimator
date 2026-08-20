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
        Schema::create('ml_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dataset_id')->constrained('datasets')->onDelete('cascade');
            $table->string('filename')->unique(); // Nama unik (model_timestamp.pkl)
            $table->string('version_name'); // Nama deskriptif (Model V1)
            $table->decimal('mape', 8, 4)->nullable(); // Menyimpan metrik
            $table->decimal('rmse', 20, 2)->nullable();
            $table->decimal('r2', 8, 4)->nullable();
            $table->boolean('is_active')->default(false); // Penanda model aktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ml_models');
    }
};
