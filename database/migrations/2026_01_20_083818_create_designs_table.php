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
        Schema::create('designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Shape & Size
            $table->string('shape')->nullable();
            $table->float('length')->nullable();
            $table->float('width')->nullable();
            $table->float('depth')->nullable();

            // Style & Colors
            $table->string('pool_style')->nullable();
            $table->string('water_color')->nullable();
            $table->string('tile_color')->nullable();

            // Features
            $table->boolean('stairs')->default(false);
            $table->boolean('lights')->default(false);
            $table->boolean('infinity')->default(false);
            $table->boolean('tile_borders')->default(false);
            $table->boolean('fountain')->default(false);
            $table->boolean('jets')->default(false);

            // Environment
            $table->string('surrounding')->nullable();
            $table->string('lighting')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('designs');
    }
};
