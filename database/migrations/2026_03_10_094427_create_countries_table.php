<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
        $table->string('country_id', 2)->primary(); // Primary Key (Non-incrementing)
        $table->string('country_name', 40)->nullable();
        $table->foreignId('region_id')->constrained('regions', 'region_id')->onDelete('cascade');
        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};