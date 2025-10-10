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
        Schema::table('produits', function (Blueprint $table) {
            // Si vous souhaitez modifier des propriétés de la colonne 'image', faites-le ici
            $table->text('image')->nullable()->change();

        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // Si vous devez revenir à l'ancienne définition, utilisez dropColumn
            // $table->dropColumn('image');
        });
    }
};
