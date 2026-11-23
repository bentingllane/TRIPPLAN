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
        if (Schema::hasTable('tourist_destinations')) {
            Schema::table('tourist_destinations', function (Blueprint $table) {
                $table->index(['region_name', 'province_name', 'municipality_name'], 'dest_location_idx');
            });

            return;
        }

        Schema::create('tourist_destinations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('region_name', 120)->index();
            $table->string('province_name', 120)->nullable();
            $table->string('municipality_name', 120)->nullable();
            $table->string('category', 60)->index();
            $table->text('summary');
            $table->text('description');
            $table->json('activities')->nullable();
            $table->string('best_time')->nullable();
            $table->string('entrance_fee')->nullable();
            $table->string('operating_hours')->nullable();
            $table->text('travel_tips')->nullable();
            $table->json('nearby_attractions')->nullable();
            $table->text('image_url')->nullable();
            $table->string('image_credit')->nullable();
            $table->text('image_source_url')->nullable();
            $table->text('source_url');
            $table->string('source_name');
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['region_name', 'province_name', 'municipality_name'], 'dest_location_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tourist_destinations');
    }
};
