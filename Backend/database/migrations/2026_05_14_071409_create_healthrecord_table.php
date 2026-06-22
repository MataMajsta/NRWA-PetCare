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
        Schema::create('healthrecord', function (Blueprint $table) {
            $table->id();
            $table->enum('tip', ['cijepljenje', 'pregled', 'terapija'])->default('pregled');
            $table->string('opis');
            $table->timestamp('datum');
            $table->timestamp('sljedecidatum')->nullable();
            $table->timestamps();

            $table->foreignId('petId')->onDelete('cascade');
            $table->foreign('petId')->references('id')->on('pet')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('healthrecord');
    }
};