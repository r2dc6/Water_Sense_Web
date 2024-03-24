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
        Schema::create('water_tests', function (Blueprint $table) {
            $table->id();
            // $table->string('title')->nullable();
            // $table->string('location')->nullable();
            // $table->string('pH');
            // $table->string('lead');
            // $table->string('nitrate');
            // $table->string('chlorine');
            // $table->string('turbidity');
            // $table->string('tds');
            // $table->string('coliform');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('water_tests');
    }
};
