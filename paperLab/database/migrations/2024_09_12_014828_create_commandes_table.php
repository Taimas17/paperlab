<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Client;
use App\Models\Produit;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_name')->nullable(); // Nom de l'utilisateur
            $table->string('user_email')->nullable(); // Email de l'utilisateur
            $table->foreignId('user_id')->nullable();
            $table->string('nom');
            $table->string('prenom');
            $table->string('pays');
            $table->string('ville');
            $table->string('adresse');
            $table->string('phone');
            $table->string('amount');
            $table->string('transaction_id')->nullable(); // Peut être 'Nature' ou 'Financier'
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
