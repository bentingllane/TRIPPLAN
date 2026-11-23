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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('destination', 255);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedTinyInteger('travelers');
            $table->unsignedInteger('group_budget');
            $table->string('travel_style', 30);
            $table->json('activities')->nullable();
            $table->date('activity_date')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'start_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
