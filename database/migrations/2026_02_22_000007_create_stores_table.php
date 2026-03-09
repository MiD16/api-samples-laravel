<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('owner_id');
            $table->string('title', 255);
            $table->text('desc');

            // Location (human-readable)
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();

            // Location (spatial)
            $table->geometry('location');
            $table->string('area', 255)->nullable();
            $table->string('street_name', 255)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('details')->nullable();
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->integer('rating_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('owner_id')->references('id')->on('users');

            // Indexes
            $table->index('rating_avg');
        });

        // Enforce SRID 4326
        DB::statement(
            'ALTER TABLE stores 
             MODIFY location POINT NULL SRID 4326'
        );

        # Fix the "All parts of a SPATIAL index must be NOT NULL" exception
        DB::statement(
            'ALTER TABLE stores 
            MODIFY location POINT NOT NULL SRID 4326'
        );

        // Spatial index
        Schema::table('stores', function (Blueprint $table) {
            $table->spatialIndex('location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
