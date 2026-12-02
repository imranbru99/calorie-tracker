<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calorie_bites', function (Blueprint $table) {
            $table->id();
            $table->string('food');
            $table->unsignedInteger('kcal')->default(0);
            $table->string('slot');
            $table->boolean('guessed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calorie_bites');
    }
};
