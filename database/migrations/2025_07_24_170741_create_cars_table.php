<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agent_id'); // Foreign key to users or agents table
            $table->string('car_name');
            $table->string('slug')->unique();
            $table->decimal('daily_rent_price', 10, 2);
            $table->string('image')->nullable(); // Store file path
            $table->string('color');
            $table->year('year');
            $table->string('type'); // e.g. SUV, Sedan
            $table->string('model');
            $table->string('brand')->nullable();
            $table->integer('people'); // seating capacity
            $table->integer('speed'); // in km/h or mph
            $table->decimal('latitude', 10, 7)->nullable(); // for tracking
            $table->decimal('longitude', 10, 7)->nullable();
            $table->enum('status', ['available', 'rented', 'maintenance'])->default('available');
            $table->boolean('is_verified')->default(false); // for admin to verify agent uploads
            $table->timestamps();
            $table->foreign('agent_id')->references('id')->on('users')->onDelete('cascade');
        });
    }





    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
