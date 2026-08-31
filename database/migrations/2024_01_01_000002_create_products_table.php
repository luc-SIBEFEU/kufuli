<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('type')->nullable(); // ex: All in one, 2 in one...
            $table->text('fonctionnalites')->nullable(); // liste des fonctionnalités
            $table->decimal('prix_unitaire', 10, 2);
            $table->decimal('prix_installation', 10, 2)->default(0);
            $table->string('image')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
