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
        Schema::create('pet', function (Blueprint $table) {
            $table->id();
            $table->string('ime');
            $table->enum('vrsta', ['pas', 'macka', 'ptica', 'ostalo'])->default('ostalo');
            $table->string('pasmina');
            $table->timestamp('datumrodjenja');
            $table->char('spol');
            $table->timestamps();

            $table->foreignId('korisnikId')->onDelete('cascade');
            $table->foreign('korisnikId')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet');
    }
};