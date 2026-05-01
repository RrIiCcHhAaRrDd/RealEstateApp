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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('address');
            $table->string('suburb');
            $table->smallInteger('postcode');
            $table->smallInteger('price');
            $table->enum('bedrooms', ['1', '2', '3']);
            $table->enum('bathrooms', ['1', '2', '3']);
            $table->enum('building', ['Apartment', 'House', 'Townhouse', 'Unit']);
            $table->string('url')->nullable();
            $table->string('agent')->nullable();
            $table->string('office')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
