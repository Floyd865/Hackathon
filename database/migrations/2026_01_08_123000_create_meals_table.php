<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->onDelete('cascade');
            $table->date('date');
            $table->string('meal_type')->default('lunch');
            $table->text('menu')->nullable();
            $table->boolean('is_organic')->default(false);
            $table->timestamps();

            $table->unique(['child_id', 'date', 'meal_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
