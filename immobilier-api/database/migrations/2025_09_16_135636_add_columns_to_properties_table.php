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
        Schema::table('properties', function (Blueprint $table) {
            if (!Schema::hasColumn('properties', 'size')) {
                $table->integer('size')->nullable()->after('address');
            }
            if (!Schema::hasColumn('properties', 'bedrooms')) {
                $table->integer('bedrooms')->nullable()->after('size');
            }
            if (!Schema::hasColumn('properties', 'bathrooms')) {
                $table->integer('bathrooms')->nullable()->after('bedrooms');
            }
            if (!Schema::hasColumn('properties', 'type')) {
                $table->enum('type', ['villa', 'maison', 'appartement'])
                      ->nullable()
                      ->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            if (Schema::hasColumn('properties', 'size')) {
                $table->dropColumn('size');
            }
            if (Schema::hasColumn('properties', 'bedrooms')) {
                $table->dropColumn('bedrooms');
            }
            if (Schema::hasColumn('properties', 'bathrooms')) {
                $table->dropColumn('bathrooms');
            }
            if (Schema::hasColumn('properties', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};