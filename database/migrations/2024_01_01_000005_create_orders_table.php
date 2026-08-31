<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->unsignedInteger('quantite')->default(1);
            $table->enum('forfait', ['achat', 'achat_installation'])->default('achat');
            $table->string('ville');
            $table->string('quartier');
            // $table->string('latitude')->nullable();
            // $table->string('longitude')->nullable();
            // $table->string('adresse_complete')->nullable();
            $table->enum('statut', ['en_attente', 'livre', 'installe'])->default('en_attente');
            $table->enum('mode_paiement', ['sur_place', 'en_ligne'])->default('sur_place');
            $table->enum('statut_paiement', ['en_attente', 'paye', 'echoue'])->default('en_attente');
            $table->decimal('montant_total', 10, 2);
            $table->string('reference_transaction')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
