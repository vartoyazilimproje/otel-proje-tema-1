<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_numbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();
            $table->string('number');
            $table->string('floor_label');
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->unique(['room_type_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_numbers');
    }
};
