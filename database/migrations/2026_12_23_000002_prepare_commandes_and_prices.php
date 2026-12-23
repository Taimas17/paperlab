<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Le franc CFA n'a pas de centimes : tous les montants deviennent des entiers.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['produits' => 'prix', 'vedettes' => 'prix', 'commandes' => 'amount'] as $table => $colonne) {
            foreach (DB::table($table)->get(['id', $colonne]) as $ligne) {
                DB::table($table)->where('id', $ligne->id)->update([$colonne => (int) round((float) $ligne->$colonne)]);
            }
            Schema::table($table, fn (Blueprint $t) => $t->unsignedInteger($colonne)->change());
        }

        Schema::table('commandes', function (Blueprint $table) {
            $table->string('mode_paiement')->nullable();
            $table->timestamp('paye_le')->nullable();
            $table->unique('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropUnique(['transaction_id']);
            $table->dropColumn(['mode_paiement', 'paye_le']);
        });
        Schema::table('commandes', fn (Blueprint $t) => $t->string('amount')->change());
        Schema::table('vedettes', fn (Blueprint $t) => $t->string('prix')->change());
        Schema::table('produits', fn (Blueprint $t) => $t->float('prix')->change());
    }
};
