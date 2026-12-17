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
        Schema::create('flats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('neighborhood_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('title');
            $table->text('description');
            $table->string('address');

            $table->integer('rooms');
            $table->integer('beds');
            $table->integer('bathrooms');
            $table->integer('max_guests');

           $table->decimal('price_per_night', 8, 2);
           $table->decimal('cleaning_fee', 8, 2);

           $table->integer('min_nights')->default(2);
           $table->boolean('is_published')->default(false);

           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flats');
    }
};
