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
        Schema::create('paniers', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string('libelleproduit')->nullable();
            $table->string('image')->nullable();
             $table->string('prix')->nullable();
            $table->integer('quantite')->nullable();
            $table->integer('user_id');
            $table->integer('produit_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paniers');
    }
};
