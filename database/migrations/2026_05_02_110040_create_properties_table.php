<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('address');
            $table->string('district'); // Cikarang, Rawalumbu, dll
            $table->string('city')->default('Bekasi');
            $table->decimal('price', 15, 2); // 15 digit total, 2 angka di belakang koma
            $table->string('property_type');
            $table->integer('bedrooms');
            $table->integer('bathrooms');
            $table->integer('carports')->default(0);
            $table->integer('land_area')->nullable(); // Boleh kosong (NULL) untuk apartemen
            $table->integer('building_area');
            $table->string('image')->nullable();
            $table->string('image_2')->nullable();
            $table->string('image_3')->nullable();
            $table->string('eco_badge')->nullable();
            $table->boolean('is_new_launch')->default(0);
            $table->boolean('is_featured')->default(0);
            $table->string('agent_name');
            $table->string('agent_title');
            $table->string('status')->default('available');
            $table->timestamps(); // Ini akan otomatis membuat kolom created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};